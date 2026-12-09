<?php

namespace App\Http\Controllers;

use App\Models\CatatanHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CatatanHarianController extends Controller
{
    /**
     * Tampilkan form catatan harian.
     * Jika sudah ada catatan hari ini, isi form dengan data tersebut.
     */
    public function create()
    {
        $today   = Carbon::today()->toDateString();
        $catatan = CatatanHarian::where('user_id', Auth::id())
            ->where('tanggal', $today)
            ->first();

        return view('pages.catat', compact('catatan', 'today'));
    }

    /**
     * Simpan atau update catatan harian.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jam_tidur'  => ['required', 'date_format:H:i'],
            'jam_bangun' => ['required', 'date_format:H:i'],
            'fokus'      => ['required', 'integer', 'between:1,5'],
            'kelelahan'  => ['required', 'integer', 'between:1,5'],
            'gangguan'   => ['nullable', 'string', 'max:100'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        // Hitung durasi tidur
        $tidur  = Carbon::createFromFormat('H:i', $request->jam_tidur);
        $bangun = Carbon::createFromFormat('H:i', $request->jam_bangun);

        // Jika bangun lebih awal dari tidur, tambah 1 hari (melewati tengah malam)
        if ($bangun->lte($tidur)) {
            $bangun->addDay();
        }
        $durasiMenit = (int) $tidur->diffInMinutes($bangun);

        // Hitung status otomatis
        $status = CatatanHarian::hitungStatus(
            $durasiMenit,
            (int) $request->fokus,
            (int) $request->kelelahan
        );

        // Simpan atau update (upsert per user per hari)
        CatatanHarian::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'tanggal' => Carbon::today()->toDateString(),
            ],
            [
                'jam_tidur'          => $request->jam_tidur,
                'jam_bangun'         => $request->jam_bangun,
                'durasi_tidur_menit' => $durasiMenit,
                'fokus'              => $request->fokus,
                'kelelahan'          => $request->kelelahan,
                'gangguan'           => $request->gangguan,
                'catatan'            => $request->catatan,
                'status_harian'      => $status,
            ]
        );

        return redirect()->route('ringkasan')
            ->with('success', 'Catatan harian berhasil disimpan! Status: ' . $status);
    }
}
