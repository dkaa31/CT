<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'user_id',
        'notif_jeda',
        'notif_catat',
        'notif_email',
        'target_belajar_jam',
        'target_tidur_jam',
    ];

    protected $casts = [
        'notif_jeda'       => 'boolean',
        'notif_catat'      => 'boolean',
        'notif_email'      => 'boolean',
        'target_belajar_jam' => 'integer',
        'target_tidur_jam'   => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ambil pengaturan user; otomatis buat default jika belum ada.
     */
    public static function getForUser(int $userId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId],
            [
                'notif_jeda'       => true,
                'notif_catat'      => true,
                'notif_email'      => false,
                'target_belajar_jam' => 4,
                'target_tidur_jam'   => 7,
            ]
        );
    }
}
