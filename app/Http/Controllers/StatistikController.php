<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Logbook; // pastikan model Logbook ada
use Carbon\Carbon;

class StatistikController extends Controller
{
    public function statistik()
    {
        $userId = Auth::id();

        // Ambil semua logbook peserta yang sedang login
        $logbooks = Logbook::where('user_id', $userId)
            ->orderBy('date', 'asc')
            ->get();

        // Inisialisasi array statistik per minggu (1 bulan = 4 minggu)
        $attendance = [];
        $alpa = [];
        $izin = [];
        $hadir = [];

        // Hitung data per minggu
        for ($week = 1; $week <= 4; $week++) {
            $weekly = $logbooks->filter(function($item) use ($week) {
                return Carbon::parse($item->date)->weekOfMonth == $week;
            });

            $attendance[$week] = $weekly->count(); // total aktivitas minggu ini
            $alpa[$week] = $weekly->where('status', 'alpa')->count();
            $izin[$week] = $weekly->where('status', 'izin')->count();
            $hadir[$week] = $weekly->where('status', 'hadir')->count();
        }

        return view('peserta.statistik_peserta', compact('attendance', 'alpa', 'izin', 'hadir'));
    }
}
