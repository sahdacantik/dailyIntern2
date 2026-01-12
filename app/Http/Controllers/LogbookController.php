<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    // ================= PESERTA =================

    // Halaman logbook peserta
    public function laporan()
    {
        $userId = Auth::id();

        $logbooks = Logbook::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->get();

        return view('peserta.laporan_peserta', compact('logbooks'));
    }

    // Simpan logbook peserta
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
        ]);

        Logbook::create([
            'user_id' => Auth::id(),
            'date' => now()->toDateString(),
            'description' => $request->description
        ]);

        return back()->with('success', 'Logbook berhasil disimpan!');
    }

    // ================= ADMIN =================

    // Admin lihat semua logbook peserta
    public function index()
    {
        $logbooks = Logbook::with('user.peserta')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.laporan_admin', compact('logbooks'));
    }
}
