<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuotaMagang extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulan',
        'kuota_maksimal',
        'jumlah_terisi'
    ];
}
