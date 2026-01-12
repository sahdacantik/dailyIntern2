<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringController extends Controller
{
    // 🔵 Tampilkan halaman Monitoring (Blade)
    public function index()
    {
        return view('admin.monitoring'); 
    }

    // 🔵 Ambil semua data peserta
    public function getPeserta()
    {
        $peserta = Peserta::withCount([
            'attendances',
            'izin',
            'logbooks'
        ])->get();

        return response()->json($peserta);
    }

    // 🔵 Ambil detail peserta per ID
    public function getDetail($id)
    {
        $peserta = Peserta::with([
            'attendances',
            'izin',
            'logbooks'
        ])->findOrFail($id);

        return response()->json($peserta);
    }
}
