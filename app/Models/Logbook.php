<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'description',
    ];

    // Relasi ke User (setiap logbook dimiliki 1 user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
