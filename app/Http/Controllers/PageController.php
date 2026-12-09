<?php

namespace App\Http\Controllers;

use App\Models\SesiBelajar;
use App\Models\CatatanHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PageController extends Controller
{
    public function beranda()
    {
        $userId = Auth::id();

        // Data sesi hari ini
        $riwayatHariIni = SesiBelajar::where('user_id', $userId)
            ->where('tanggal', today())
            ->orderBy('created_at', 'asc')
            ->get();

        $totalBelajarMenit   = SesiBelajar::totalHariIni($userId);
        $totalIstirahatMenit = SesiBelajar::totalIstirahatHariIni($userId);

        // Target belajar dari pengaturan user (default 240 menit / 4 jam)
        $pengaturan = \App\Models\Pengaturan::getForUser($userId);
        $targetBelajarMenit = $pengaturan->target_belajar_jam * 60;
        $pctBelajar  = $targetBelajarMenit > 0
            ? min(100, round(($totalBelajarMenit / $targetBelajarMenit) * 100))
            : 0;

        // Target istirahat (default 90 menit)
        $targetIstirahatMenit = 90;
        $pctIstirahat = $targetIstirahatMenit > 0
            ? min(100, round(($totalIstirahatMenit / $targetIstirahatMenit) * 100))
            : 0;

        // Catatan harian hari ini untuk status
        $catatanHariIni = CatatanHarian::where('user_id', $userId)
            ->where('tanggal', today())
            ->first();

        // Hitung rasio keseimbangan untuk status bar
        $totalAktivitasMenit = $totalBelajarMenit + $totalIstirahatMenit;
        $pctBelajarRasio   = $totalAktivitasMenit > 0
            ? round(($totalBelajarMenit   / $totalAktivitasMenit) * 100) : 50;
        $pctIstirahatRasio = 100 - $pctBelajarRasio;

        return view('pages.beranda', compact(
            'riwayatHariIni',
            'totalBelajarMenit',
            'totalIstirahatMenit',
            'targetBelajarMenit',
            'targetIstirahatMenit',
            'pctBelajar',
            'pctIstirahat',
            'catatanHariIni',
            'pctBelajarRasio',
            'pctIstirahatRasio'
        ));
    }

    /**
     * Ringkasan Mingguan — data asli 7 hari terakhir dari database.
     */
    public function ringkasan()
    {
        $userId    = Auth::id();
        $endDate   = Carbon::today();
        $startDate = Carbon::today()->subDays(6); // 7 hari termasuk hari ini
        $prevStart = Carbon::today()->subDays(13);
        $prevEnd   = Carbon::today()->subDays(7);

        // Target belajar dari pengaturan user
        $targetBelajarJam = \App\Models\Pengaturan::getForUser($userId)->target_belajar_jam;

        // ── Catatan harian minggu ini (keyBy tanggal) ──
        $catatanMingguan = CatatanHarian::where('user_id', $userId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->keyBy(fn ($c) => $c->tanggal->toDateString());

        // ── Sesi belajar (selesai) minggu ini ──
        $sesiBelajarMingguan = SesiBelajar::where('user_id', $userId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('tipe', 'belajar')
            ->where('status', 'selesai')
            ->get()
            ->groupBy(fn ($s) => $s->tanggal->toDateString());

        $sesiJedaMingguan = SesiBelajar::where('user_id', $userId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('tipe', 'jeda')
            ->where('status', 'selesai')
            ->get()
            ->groupBy(fn ($s) => $s->tanggal->toDateString());

        // ── Bangun array 7 hari ──
        $hariLabel = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date  = Carbon::today()->subDays($i);
            $key   = $date->toDateString();

            $belajarMenit   = ($sesiBelajarMingguan[$key] ?? collect())->sum('durasi_menit');
            $jedaMenit      = ($sesiJedaMingguan[$key] ?? collect())->sum('durasi_menit');
            $tidurJam       = isset($catatanMingguan[$key])
                ? $catatanMingguan[$key]->durasi_tidur_menit / 60
                : null;

            $days[] = [
                'tanggal'    => $key,
                'label'      => $hariLabel[$date->dayOfWeek],
                'belajar'    => round($belajarMenit / 60, 1),   // jam
                'istirahat'  => round($jedaMenit / 60, 1),      // jam
                'tidur'      => $tidurJam !== null ? round($tidurJam, 1) : null,
                'today'      => $i === 0,
            ];
        }

        // ── Total & rata-rata ──
        $totalBelajarMenit  = $sesiBelajarMingguan->flatten()->sum('durasi_menit');
        $totalJedaMenit     = $sesiJedaMingguan->flatten()->sum('durasi_menit');
        $totalSesiSelesai   = $sesiBelajarMingguan->flatten()->count();

        $rataRataBelajar   = round(($totalBelajarMenit / 60) / 7, 1);   // jam/hari
        $rataRataIstirahat = round(($totalJedaMenit / 60) / 7, 1);      // jam/hari

        // Rata-rata tidur (hanya dari hari yang ada catatan)
        $catatanCount = $catatanMingguan->count();
        $rataRataTidur = $catatanCount > 0
            ? round(($catatanMingguan->sum('durasi_tidur_menit') / 60) / $catatanCount, 1)
            : 0;

        // ── Perbandingan minggu lalu (untuk tren) ──
        $totalBelajarMingguLalu = SesiBelajar::where('user_id', $userId)
            ->whereBetween('tanggal', [$prevStart, $prevEnd])
            ->where('tipe', 'belajar')
            ->where('status', 'selesai')
            ->sum('durasi_menit');
        $rataRataMingguLalu = round(($totalBelajarMingguLalu / 60) / 7, 1);
        $trenBelajar        = round($rataRataBelajar - $rataRataMingguLalu, 1); // + / - jam

        // ── Indeks keseimbangan (rasio belajar : istirahat) ──
        $totalAktivitas = $totalBelajarMenit + $totalJedaMenit;
        if ($totalAktivitas > 0) {
            $pctBelajarDariAktivitas = round(($totalBelajarMenit / $totalAktivitas) * 100);
            // Ideal: ~70% belajar dari total aktivitas
            $indeksKeseimbangan = min(100, round(100 - abs(70 - $pctBelajarDariAktivitas) * 2.5));
        } else {
            $pctBelajarDariAktivitas = 0;
            $indeksKeseimbangan = 0;
        }
        $rasio = $totalJedaMenit > 0
            ? '1 : ' . round($totalBelajarMenit / $totalJedaMenit, 1)
            : '1 : 0';

        // Status mingguan
        $statusMingguan = 'SEIMBANG';
        if ($rataRataTidur > 0 && $rataRataTidur < 6) {
            $statusMingguan = 'RISIKO KELELAHAN';
        } elseif ($rataRataBelajar > 8) {
            $statusMingguan = 'KELEBIHAN BELAJAR';
        } elseif ($rataRataBelajar < 1 && $totalSesiSelesai > 0) {
            $statusMingguan = 'KURANG BELAJAR';
        } elseif ($totalSesiSelesai === 0 && $catatanCount === 0) {
            $statusMingguan = 'BELUM ADA DATA';
        }

        // ── Pola fokus: hari tidur cukup (>=7j) vs kurang (<6j) ──
        $fokusTidurCukup  = $catatanMingguan->filter(fn ($c) => $c->durasi_tidur_menit >= 420);
        $fokusTidurKurang = $catatanMingguan->filter(fn ($c) => $c->durasi_tidur_menit < 360);
        $avgFokusCukup    = $fokusTidurCukup->count()  ? round($fokusTidurCukup->avg('fokus'), 1)  : null;
        $avgFokusKurang  = $fokusTidurKurang->count() ? round($fokusTidurKurang->avg('fokus'), 1) : null;

        // ── Gangguan paling sering (grouping dari kolom gangguan) ──
        $gangguanTop = CatatanHarian::where('user_id', $userId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->whereNotNull('gangguan')
            ->where('gangguan', '!=', '')
            ->selectRaw('LOWER(TRIM(gangguan)) as gangguan, COUNT(*) as total')
            ->groupByRaw('LOWER(TRIM(gangguan))')
            ->orderByDesc('total')
            ->limit(3)
            ->get();
        $gangguanTotal = max(1, $gangguanTop->sum('total'));

        // ── Hari tidur paling sedikit (untuk rekomendasi) ──
        $hariTidurTerendah = $catatanMingguan->sortBy('durasi_tidur_menit')->first();

        return view('pages.ringkasan', compact(
            'days',
            'totalBelajarMenit',
            'totalJedaMenit',
            'totalSesiSelesai',
            'rataRataBelajar',
            'rataRataIstirahat',
            'rataRataTidur',
            'rataRataMingguLalu',
            'trenBelajar',
            'indeksKeseimbangan',
            'rasio',
            'statusMingguan',
            'avgFokusCukup',
            'avgFokusKurang',
            'fokusTidurCukup',
            'fokusTidurKurang',
            'gangguanTop',
            'gangguanTotal',
            'hariTidurTerendah',
            'targetBelajarJam',
            'startDate',
            'endDate'
        ));
    }

    public function atur()
    {
        $pengaturan = \App\Models\Pengaturan::getForUser(Auth::id());

        return view('pages.atur', compact('pengaturan'));
    }
}
