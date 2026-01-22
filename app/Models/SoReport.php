<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini

class SoReport extends Model
{
    protected $fillable = [
        'so_date',
        'user_id',
        'total_asset',
        'total_scanned',
        'total_good',
        'total_repair',
        'total_broken',
        'is_validated',
        'validated_at',
    ];

    /**
     * Relasi ke model User
     * Agar kita bisa mengambil nama orang yang melakukan validasi
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
