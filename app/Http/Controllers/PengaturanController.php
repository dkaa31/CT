<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\CatatanHarian;
use App\Models\SesiBelajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PengaturanController extends Controller
{
    /**
     * Simpan pengaturan user (dipanggil via AJAX dari halaman /atur).
     */
    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'notif_jeda'       => ['nullable', 'boolean'],
            'notif_catat'      => ['nullable', 'boolean'],
            'notif_email'      => ['nullable', 'boolean'],
            'target_belajar'   => ['required', 'integer', 'between:3,6'],
            'target_tidur'     => ['required', 'integer', 'between:6,8'],
        ]);

        $pengaturan = Pengaturan::getForUser(Auth::id());

        $pengaturan->update([
            'notif_jeda'       => (bool) ($validated['notif_jeda'] ?? false),
            'notif_catat'      => (bool) ($validated['notif_catat'] ?? false),
            'notif_email'      => (bool) ($validated['notif_email'] ?? false),
            'target_belajar_jam' => $validated['target_belajar'],
            'target_tidur_jam'   => $validated['target_tidur'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan tersimpan di server.',
            'data'    => [
                'target_belajar' => $pengaturan->target_belajar_jam,
                'target_tidur'   => $pengaturan->target_tidur_jam,
            ],
        ]);
    }

    /**
     * Ekspor seluruh data user sebagai file JSON.
     */
    public function ekspor()
    {
        $userId = Auth::id();

        $data = [
            'exported_at'    => now()->toIso8601String(),
            'mahasiswa'      => [
                'nama'     => Auth::user()->name,
                'nim'      => Auth::user()->nim,
                'semester' => Auth::user()->semester,
            ],
            'pengaturan'     => Pengaturan::getForUser($userId)->only([
                'notif_jeda', 'notif_catat', 'notif_email',
                'target_belajar_jam', 'target_tidur_jam',
            ]),
            'catatan_harian' => CatatanHarian::where('user_id', $userId)
                ->orderBy('tanggal')->get()->makeHidden(['id', 'user_id']),
            'sesi_belajar'   => SesiBelajar::where('user_id', $userId)
                ->orderBy('tanggal')->get()->makeHidden(['id', 'user_id']),
        ];

        $filename = 'restudy-export-' . now()->format('Y-m-d') . '.json';

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Hapus seluruh data aktivitas user (catatan + sesi).
     * Pengaturan & akun tidak dihapus.
     */
    public function hapusData()
    {
        $userId = Auth::id();

        $catatan = CatatanHarian::where('user_id', $userId)->count();
        $sesi    = SesiBelajar::where('user_id', $userId)->count();

        CatatanHarian::where('user_id', $userId)->delete();
        SesiBelajar::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'message' => "Semua data dihapus ({$catatan} catatan, {$sesi} sesi).",
        ]);
    }
}
