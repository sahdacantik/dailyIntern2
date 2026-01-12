<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen; 
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        // Ambil semua dokumen dari database
        $dokumens = Dokumen::all();

        // Return view dokumen_admin dengan data dokumen
        return view('admin.dokumen_admin', compact('dokumens'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|in:belum,sedang,selesai',
            'periode' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
        ]);

        // Upload file
        $path = $request->file('file')->store('dokumen', 'public');

        // Simpan ke database
        $dokumen = Dokumen::create([
            'nama' => $request->nama,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'periode' => $request->periode,
            'file_path' => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diupload!',
            'data' => $dokumen
        ]);
    }
}

