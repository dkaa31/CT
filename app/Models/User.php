<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\Rule;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'nim',
        'semester',
        'prodi',
        'beban_sks',
        'tanggal_mulai_kuliah',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_mulai_kuliah' => 'date',
            'beban_sks' => 'integer',
        ];
    }

    /**
     * Aturan validasi username: 3–30 karakter huruf kecil, angka, titik, atau garis bawah.
     * Tanpa "@" sehingga login bisa membedakan username dari email.
     *
     * @return array<int, mixed>
     */
    public static function usernameRules(?self $ignore = null): array
    {
        return [
            'required',
            'string',
            'min:3',
            'max:30',
            'regex:/^[a-z0-9._]+$/',
            Rule::unique('users', 'username')->ignore($ignore?->id),
        ];
    }

    /**
     * Pesan validasi username dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public static function usernameMessages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 30 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, titik, dan garis bawah.',
            'username.unique' => 'Username sudah dipakai akun lain.',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    /**
     * Hitung pekan kuliah saat ini berdasarkan tanggal_mulai_kuliah.
     * Kembalikan null kalau belum diisi.
     */
    public function getPekanKuliahAttribute(): ?int
    {
        if (! $this->tanggal_mulai_kuliah) {
            return null;
        }
        $mulai = $this->tanggal_mulai_kuliah->startOfDay();
        $hari = (int) $mulai->diffInDays(now()->startOfDay());
        $pekan = (int) floor($hari / 7) + 1;

        return $pekan > 0 ? $pekan : 1;
    }
}
