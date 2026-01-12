<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query attendance + relasi user
        $query = Attendance::with('user')->orderBy('tanggal', 'desc');

        // Filter berdasarkan user_id (kalau dikirim)
        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }

        // Filter berdasarkan rentang tanggal (from & to)
        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->to);
        }

        // 🔹 Filter tambahan: berdasarkan satu tanggal spesifik
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // 🔹 Filter tambahan: berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', 'like', '%' . $request->status . '%');
        }

        // Ambil hasil akhir
        $attendances = $query->get();

        // Kirim semua data ke view
        return view('admin.absensi_admin', [
            'attendances' => $attendances,
            'selectedTanggal' => $request->tanggal,
            'selectedStatus' => $request->status,
        ]);
    }

    public function pesertaAbsensi()
    {
        $user = Auth::user();

        // Riwayat (5 terakhir)
        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        // Ambil data absensi hari ini (jika ada)
        $statusHariIni = Attendance::where('user_id', $user->id)
            ->whereDate('tanggal', Carbon::today('Asia/Jakarta'))
            ->first();

        // Kirim ke view. Saya kirim juga 'riwayat' alias supaya blade lama tetap jalan
        return view('peserta.absensi_peserta', [
            'attendances' => $attendances,
            'riwayat' => $attendances,
            'statusHariIni' => $statusHariIni,
        ]);
    }

    public function absenMasuk(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $tanggalHariIni = $now->toDateString();

        // Cek apakah sudah absen masuk
        $cek = Attendance::where('user_id', $user->id)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        if ($cek) {
            return redirect()->back()->with('error', 'Kamu sudah absen masuk hari ini!');
        }

        // Tentukan status berdasarkan jam
        $status = $now->gt(Carbon::createFromTime(9, 0, 0, 'Asia/Jakarta'))
            ? 'Masuk Telat'
            : 'Hadir Tepat Waktu';

        Attendance::create([
            'user_id' => $user->id,
            'tanggal' => $tanggalHariIni,
            'jam_masuk' => $now->format('H:i:s'),
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Absen masuk berhasil!');
    }

    public function absenKeluar(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $tanggalHariIni = $now->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'Kamu belum absen masuk!');
        }

        if ($attendance->jam_keluar) {
            return redirect()->back()->with('error', 'Kamu sudah absen keluar hari ini!');
        }

        // Tambah status berdasarkan jam keluar
        if ($now->lt(Carbon::createFromTime(15, 0, 0, 'Asia/Jakarta'))) {
            $attendance->status .= ' & Pulang Lebih Awal';
        } else {
            $attendance->status .= ' & Pulang Tepat Waktu';
        }

        $attendance->jam_keluar = $now->format('H:i:s');
        $attendance->save();

        return redirect()->back()->with('success', 'Absen keluar berhasil!');
    }
}
