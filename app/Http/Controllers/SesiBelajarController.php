<?php

namespace App\Http\Controllers;

use App\Models\SesiBelajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SesiBelajarController extends Controller
{
    /**
     * Tampilkan halaman timer dengan data sesi aktif hari ini.
     */
    public function index()
    {
        $riwayat = SesiBelajar::where('user_id', Auth::id())
            ->where('tanggal', today())
            ->orderBy('created_at', 'desc')
            ->get();

        $totalBelajarMenit   = SesiBelajar::totalHariIni(Auth::id());
        $totalIstirahatMenit = SesiBelajar::totalIstirahatHariIni(Auth::id());

        return view('pages.timer', compact('riwayat', 'totalBelajarMenit', 'totalIstirahatMenit'));
    }

    /**
     * Simpan sesi setelah timer selesai (AJAX dari tombol Selesai & Simpan).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_sesi'     => ['required', 'string', 'max:150'],
            'mata_kuliah'   => ['nullable', 'string', 'max:100'],
            'kode_mk'       => ['nullable', 'string', 'max:20'],
            'durasi_menit'  => ['required', 'integer', 'min:1', 'max:720'],
            'target_menit'  => ['nullable', 'integer', 'min:0', 'max:720'],
            'tipe'          => ['required', 'in:belajar,jeda'],
            'catatan_cepat' => ['nullable', 'string', 'max:1000'],
            'mulai_jam'     => ['nullable', 'string', 'max:20'],
            'selesai_jam'   => ['nullable', 'string', 'max:20'],
        ]);

        // Normalisasi jam ke format H:i:s
        $mulaiJam = $request->mulai_jam
            ? substr($request->mulai_jam, 0, 8)
            : Carbon::now()->subMinutes((int) $request->durasi_menit)->format('H:i:s');

        $selesaiJam = $request->selesai_jam
            ? substr($request->selesai_jam, 0, 8)
            : Carbon::now()->format('H:i:s');

        $sesi = SesiBelajar::create([
            'user_id'       => Auth::id(),
            'nama_sesi'     => $request->nama_sesi,
            'mata_kuliah'   => $request->mata_kuliah,
            'kode_mk'       => $request->kode_mk,
            'durasi_menit'  => (int) $request->durasi_menit,
            'target_menit'  => max(1, (int) ($request->target_menit ?? $request->durasi_menit)),
            'status'        => 'selesai',
            'tipe'          => $request->tipe,
            'catatan_cepat' => $request->catatan_cepat,
            'mulai_jam'     => $mulaiJam,
            'selesai_jam'   => $selesaiJam,
            'tanggal'       => today(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesi berhasil disimpan!',
            'sesi_id' => $sesi->id,
            'durasi'  => $sesi->durasi_format,
        ]);
    }

    /**
     * Simpan sesi jeda (dipanggil dari tombol Ambil Jeda).
     */
    public function simpanJeda(Request $request)
    {
        $request->validate([
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:120'],
        ]);

        SesiBelajar::create([
            'user_id'      => Auth::id(),
            'nama_sesi'    => 'Jeda Istirahat',
            'durasi_menit' => $request->durasi_menit,
            'target_menit' => $request->durasi_menit,
            'status'       => 'selesai',
            'tipe'         => 'jeda',
            'mulai_jam'    => Carbon::now()->subMinutes($request->durasi_menit)->format('H:i:s'),
            'selesai_jam'  => Carbon::now()->format('H:i:s'),
            'tanggal'      => today(),
        ]);

        return response()->json(['success' => true]);
    }
}
