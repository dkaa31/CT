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

        $totalBelajarMenit    = SesiBelajar::totalHariIni(Auth::id());
        $totalIstirahatMenit  = SesiBelajar::totalIstirahatHariIni(Auth::id());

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
            'target_menit'  => ['nullable', 'integer', 'min:1', 'max:720'],
            'tipe'          => ['required', 'in:belajar,jeda'],
            'catatan_cepat' => ['nullable', 'string', 'max:1000'],
            'mulai_jam'     => ['nullable', 'date_format:H:i:s'],
            'selesai_jam'   => ['nullable', 'date_format:H:i:s'],
        ]);

        $sesi = SesiBelajar::create([
            'user_id'       => Auth::id(),
            'nama_sesi'     => $request->nama_sesi,
            'mata_kuliah'   => $request->mata_kuliah,
            'kode_mk'       => $request->kode_mk,
            'durasi_menit'  => $request->durasi_menit,
            'target_menit'  => $request->target_menit ?? 120,
            'status'        => 'selesai',
            'tipe'          => $request->tipe,
            'catatan_cepat' => $request->catatan_cepat,
            'mulai_jam'     => $request->mulai_jam,
            'selesai_jam'   => $request->selesai_jam ?? Carbon::now()->format('H:i:s'),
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
