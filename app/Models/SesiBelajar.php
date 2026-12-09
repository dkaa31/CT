<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesiBelajar extends Model
{
    protected $table = 'sesi_belajar';

    protected $fillable = [
        'user_id',
        'nama_sesi',
        'mata_kuliah',
        'kode_mk',
        'durasi_menit',
        'target_menit',
        'status',
        'tipe',
        'catatan_cepat',
        'mulai_jam',
        'selesai_jam',
        'tanggal',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'durasi_menit'  => 'integer',
        'target_menit'  => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Format durasi menjadi "1j 30m"
    public function getDurasiFormatAttribute(): string
    {
        $j = intdiv($this->durasi_menit, 60);
        $m = $this->durasi_menit % 60;
        return $j > 0 ? "{$j}j {$m}m" : "{$m} Menit";
    }

    // Hitung total durasi belajar hari ini per user
    public static function totalHariIni(int $userId): int
    {
        return static::where('user_id', $userId)
            ->where('tanggal', today())
            ->where('tipe', 'belajar')
            ->where('status', 'selesai')
            ->sum('durasi_menit');
    }

    // Hitung total istirahat hari ini per user
    public static function totalIstirahatHariIni(int $userId): int
    {
        return static::where('user_id', $userId)
            ->where('tanggal', today())
            ->where('tipe', 'jeda')
            ->where('status', 'selesai')
            ->sum('durasi_menit');
    }
}
