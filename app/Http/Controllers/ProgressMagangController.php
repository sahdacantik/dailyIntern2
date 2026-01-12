<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressMagangController extends Controller
{
    public function index()
    {
        // Ambil peserta berdasarkan user yang login
        $peserta = Peserta::with([
            'attendances',
            'izin',
            'logbooks'
        ])->where('user_id', Auth::id())->firstOrFail();

        return view('peserta.progress_magang', compact('peserta'));
    }
}
