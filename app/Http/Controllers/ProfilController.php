<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    /**
     * Simpan perubahan profil (nama, NIM, prodi, semester, beban SKS, tanggal mulai).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => User::usernameRules($user),
            'nim' => ['nullable', 'string', 'max:20'],
            'prodi' => ['nullable', 'string', 'max:100'],
            'semester' => ['nullable', 'string', 'max:10'],
            'beban_sks' => ['required', 'integer', 'between:1,160'],
            'tanggal_mulai_kuliah' => ['nullable', 'date'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], User::usernameMessages());

        $user->name = $request->name;
        $user->username = $request->username;
        $user->nim = $request->nim;
        $user->prodi = $request->prodi;
        $user->semester = $request->semester;
        $user->beban_sks = $request->beban_sks;
        $user->tanggal_mulai_kuliah = $request->tanggal_mulai_kuliah ?: null;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
        ]);
    }
}
