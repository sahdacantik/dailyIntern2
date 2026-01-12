<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class IzinController extends Controller
{
    // ============================
    // USER: Halaman Izin
    // ============================
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'ajukan'); // default tab

        $userId = Auth::id();

        // Semua izin user
        $izins = Izin::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->get();

        // Izin terbaru
        $latestIzin = $izins->first();

        // Ringkasan izin
        $totalIzin = $izins->count();
        $disetujui = $izins->where('status', 'disetujui')->count();
        $pending = $izins->where('status', 'menunggu')->count();

        return view('peserta.pengajuan_izin', compact(
            'tab',
            'izins',
            'latestIzin',
            'totalIzin',
            'disetujui',
            'pending'
        ));
    }

    // ============================
    // USER: Mengajukan Izin
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'alasan' => 'required|string|max:255',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'jenis_izin' => 'required|string',
        ]);

        $buktiPath = null;

        if ($request->hasFile('foto_bukti')) {
            $buktiPath = $request->file('foto_bukti')->store('bukti_izin', 'public');
        }

        Izin::create([
            'user_id' => Auth::id(),
            'alasan' => $request->alasan,
            'status' => 'menunggu',
            'foto_bukti' => $buktiPath,
            'jenis_izin' => $request->jenis_izin,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil dikirim!');
    }

    // ============================
    // ADMIN: Lihat Semua Izin
    // ============================
    public function adminIndex()
    {
        $izins = Izin::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.izin_admin', compact('izins'));
    }

    // ============================
    // ADMIN: Setujui Izin
    // ============================
    public function setuju($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status = 'disetujui';
        $izin->save();

        // Buat absensi otomatis
        \App\Models\Attendance::updateOrCreate(
            [
                'user_id' => $izin->user_id,
                'tanggal' => now()->toDateString()
            ],
            [
                'status' => 'izin'
            ]
        );

        return back()->with('success', 'Izin berhasil disetujui & kehadiran di-update.');
    }

    // ============================
    // ADMIN: Tolak Izin
    // ============================
    public function tolak($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status = 'ditolak';
        $izin->save();

        return back()->with('success', 'Izin berhasil ditolak.');
    }
}
