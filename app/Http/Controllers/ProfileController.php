<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * ✅ Tampilkan halaman profil admin/peserta.
     *    View-nya bisa beda tergantung role user.
     */
    public function edit(Request $request): View
    {
        // Kalau kamu mau bedakan admin & peserta pakai kondisi:
        if ($request->user()->role == 'admin') {
            return view('admin.profile_admin', [
                'user' => $request->user(),
            ]);
        }

        return view('peserta.profile_peserta', [
            'user' => $request->user(),
        ]);
    }

    /**
     * ✅ Update data profil (nama, email, dll).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::back()->with('status', 'Profil berhasil diperbarui!');
    }

    /**
     * ✅ Optional kalau mau fitur hapus akun.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('status', 'Akun berhasil dihapus!');
    }
}
