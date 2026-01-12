<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alasan',
        'status',
        'foto_bukti',
        'jenis_izin',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    // 🔥 Relasi ke Peserta (WAJIB untuk monitoring)
    public function peserta()
    {
        return $this->belongsTo(\App\Models\Peserta::class, 'user_id', 'user_id');
    }
}
