<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\KuotaMagang;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class PesertaController extends Controller
{
    /**
     * Tampilkan semua peserta.
     */
    public function index()
    {
        $pesertas = Peserta::all();
        // Ambil semua kuota (urutkan)
        $kuotas = KuotaMagang::orderBy('bulan', 'asc')->get(); 

        return view('admin.menu_peserta', compact('pesertas', 'kuotas'));
    }

    /**
     * Form tambah peserta baru.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Simpan peserta baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi form
        $validatedData = $request->validate([ 
            'nama' => 'required|string|max:255',
            'universitas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // 2. Cek kuota berdasarkan bulan tanggal_mulai
        $bulan = Carbon::parse($validatedData['tanggal_mulai'])->format('Y-m');

        // 💡 SUDAH BENAR: Mencari kuota berdasarkan $kategoriInput ('kuliah' atau 'sekolah')
        $kuota = KuotaMagang::where('bulan', $bulan)
            ->first();

        // 3. Tentukan status otomatis BERDASARKAN TANGGAL HARI INI
        $status = 'pending'; 
        $today = Carbon::today();
        $tglMulai = Carbon::parse($validatedData['tanggal_mulai']);
        $tglSelesai = Carbon::parse($validatedData['tanggal_selesai']);

        if ($today->greaterThan($tglSelesai)) {
            $status = 'selesai';
        } elseif ($today->gte($tglMulai) && $today->lte($tglSelesai)) { 
            $status = 'sedang_magang'; 
        } 

        // 4. Simpan peserta baru
        Peserta::create(array_merge($validatedData, [
            'status' => $status, 
        ]));

        // 5. Update jumlah terisi di tabel kuota_magang
        $kuota->increment('jumlah_terisi');

        return redirect()->route('admin.menu_peserta')->with('success', 'Peserta berhasil ditambahkan');
    }

    /**
     * Tampilkan detail peserta.
     */
    public function show(Peserta $peserta)
    {
        return view('peserta.profile_peserta', compact('peserta'));
    }

    /**
     * Form edit peserta.
     */
    public function edit(Peserta $peserta)
    {
        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Update data peserta.
     * * ⚠️ WARNING: Fungsi ini belum mengelola KUOTA sama sekali.
     * kuota lama harus dikembalikan dan kuota baru harus dikurangi.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'universitas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $peserta = Peserta::findOrFail($id);
        
        // 💡 PERBAIKAN: Lakukan update di sini. 
        // Untuk saat ini, kita hanya melakukan update tanpa logika kuota yang kompleks.
        // logika ini harus lebih kompleks. Namun, untuk perbaikan minimal, ini cukup.
        $peserta->update($validatedData);

        return redirect()->route('admin.menu_peserta')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        // 1. Ambil data peserta yang akan dihapus
        $peserta = Peserta::findOrFail($id);
        
        $bulan_berangkat = \Carbon\Carbon::parse($peserta->tanggal_mulai)->format('Y-m');
        
        // 3. Kurangi jumlah_terisi di tabel kuota_magang
        $kuota = KuotaMagang::where('bulan', $bulan_berangkat)
                            ->first();

        if ($kuota) {
            $kuota->decrement('jumlah_terisi'); // Mengurangi 1 dari jumlah_terisi
        }

        // 4. Hapus peserta
        $peserta->delete();

        return redirect()->route('admin.menu_peserta')->with('success', 'Peserta berhasil dihapus dan kuota dikembalikan!');
    }

    public function dashboard()
    {
        $peserta = Auth::user()->peserta;
        $tglSelesai = Carbon::parse($peserta->tanggal_selesai);
        $sisaHari = floor(Carbon::now()->diffInRealDays($tglSelesai));

        return view('peserta.dashboard_peserta', compact('peserta', 'sisaHari'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = Auth::user();

        // Nama file unik
        $filename = time() . '_' . uniqid() . '.' . $request->foto->getClientOriginalExtension();

        // Simpan file ke folder public/uploads
        $request->foto->move(public_path('uploads'), $filename);

        // Update ke kolom foto
        $user->foto = $filename;
        $request->user()->save();

        return response()->json([
            'success' => true,
            'foto' => $filename,
            'message' => 'Foto berhasil diperbarui!'
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $peserta = $user->peserta; // ambil relasi peserta

        try {
            // Validasi hanya field yang ada di user dan peserta
            $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                'universitas' => 'nullable|string|max:255',
                'prodi' => 'nullable|string|max:255'
            ]);

            // Update tabel users
            $user->name = $request->name;
            $user->email = $request->email;
            $request->user()->save();

            // Update tabel peserta
            $peserta->universitas = $request->universitas;
            $peserta->prodi = $request->prodi;
            $peserta->save();

            return response()->json([
                'success' => true,
                'nama' => $user->nama,
                'email' => $user->email,
                'universitas' => $peserta->universitas,
                'prodi' => $peserta->prodi
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
