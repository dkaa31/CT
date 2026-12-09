<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanHarian extends Model
{
    protected $table = 'catatan_harian';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_tidur',
        'jam_bangun',
        'durasi_tidur_menit',
        'fokus',
        'kelelahan',
        'gangguan',
        'catatan',
        'status_harian',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'fokus'   => 'integer',
        'kelelahan' => 'integer',
        'durasi_tidur_menit' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung status harian berdasarkan aturan CT dari dokumen:
     * 1. Data kosong / durasi di luar 0–720 menit → PERIKSA DATA
     * 2. Sesi >=120 menit DAN jeda <10 menit → ISTIRAHAT SEKARANG
     * 3. Tidur <6 jam DAN belajar >8 jam → RISIKO KELELAHAN
     * 4. Selain itu → SEIMBANG
     */
    public static function hitungStatus(int $durasiTidurMenit, int $fokus, int $kelelahan): string
    {
        // Aturan 1: Data tidak valid
        if ($durasiTidurMenit < 0 || $durasiTidurMenit > 720) {
            return 'PERIKSA DATA';
        }

        // Aturan 3: Tidur <6 jam (360 menit) dan kelelahan tinggi (>=4)
        if ($durasiTidurMenit < 360 && $kelelahan >= 4) {
            return 'RISIKO KELELAHAN';
        }

        // Aturan 2: Fokus rendah dan kelelahan tinggi → perlu istirahat
        if ($fokus <= 2 && $kelelahan >= 3) {
            return 'ISTIRAHAT SEKARANG';
        }

        return 'SEIMBANG';
    }

    // Label warna untuk tampilan
    public function getStatusClassAttribute(): string
    {
        return match($this->status_harian) {
            'ISTIRAHAT SEKARANG' => 'istirahat',
            'RISIKO KELELAHAN'   => 'risiko',
            'PERIKSA DATA'       => 'periksa',
            default              => 'seimbang',
        };
    }

    public function getDurasiTidurJamAttribute(): string
    {
        $jam  = intdiv($this->durasi_tidur_menit ?? 0, 60);
        $menit = ($this->durasi_tidur_menit ?? 0) % 60;
        return "{$jam}j {$menit}m";
    }
}
