<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peserta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'universitas',
        'prodi',
        'kategori',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'user_id' // tambahkan kalau belum ada
    ];

    // Accessor status otomatis
    public function getStatusAttribute()
    {
        $today = Carbon::today();

        if ($today->lt(Carbon::parse($this->tanggal_mulai))) {
            return 'pending';
        } elseif ($today->between(
            Carbon::parse($this->tanggal_mulai),
            Carbon::parse($this->tanggal_selesai)
        )) {
            return 'sedang_magang';
        } else {
            return 'selesai';
        }
    }

    // Relasi ke tabel User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    // ✅ Relasi KEHADIRAN (attendances)
    public function attendances()
    {
        return $this->hasMany(\App\Models\Attendance::class, 'user_id', 'user_id');
    }

    // ✅ Relasi IZIN
    public function izin()
    {
        return $this->hasMany(\App\Models\Izin::class, 'user_id', 'user_id');
    }

    // ✅ Relasi LOGBOOK
    public function logbooks()
    {
        return $this->hasMany(\App\Models\Logbook::class, 'user_id', 'user_id');
    }
}

