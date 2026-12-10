<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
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
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'tanggal_mulai_kuliah' => 'date',
            'beban_sks'            => 'integer',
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
        $mulai  = $this->tanggal_mulai_kuliah->startOfDay();
        $hari   = (int) $mulai->diffInDays(now()->startOfDay());
        $pekan  = (int) floor($hari / 7) + 1;
        return $pekan > 0 ? $pekan : 1;
    }
}
