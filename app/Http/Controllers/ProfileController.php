<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman informasi "Tentang Saya" (View: profile.about_me).
     *
     * @return View
     */
    public function aboutMe(): View
    {
        $user = Auth::user(); 
        
        if (!$user) {
            abort(403, 'Akses ditolak.'); 
        }

        return view('profile.about_me', compact('user'));
    }

    /**
     * Mengunggah dan memperbarui foto profil (avatar) pengguna.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updatePhoto(Request $request): RedirectResponse
{
    // ... (Validasi di sini, tidak perlu diubah) ...
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
    ], [
        'photo.required' => 'Pilih file foto sebelum menekan tombol Simpan.',
        // ... (pesan validasi lainnya) ...
    ]);

    $user = Auth::user();
    if (!$request->hasFile('photo')) {
        return redirect()->back()->with('error', '❌ File foto tidak ditemukan setelah validasi. Coba lagi.');
    }
    
    $photoFile = $request->file('photo');
    
    try {
        // 1. Proses Penyimpanan Foto Baru
        $fileName = 'user-' . $user->id . '-' . time() . '.' . $photoFile->getClientOriginalExtension();
        
        // REVISI KRITIS: Menggunakan parameter DISK 'public' di akhir
        $path = $photoFile->storeAs('profile-photos', $fileName, 'public'); 

        // 2. Hapus Foto Lama
        if ($user->profile_photo_path && Storage::exists($user->profile_photo_path)) {
            Storage::delete($user->profile_photo_path);
        }

        // 3. Update Database
        $user->profile_photo_path = $path; 
        $user->profile_photo_url = asset($path); // Gunakan asset() untuk URL absolut yang benar
        $user->save();

        return redirect()->route('profile.about-me')->with('success', '✅ Foto profil berhasil diperbarui!');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', '❌ Gagal menyimpan file. Pastikan izin folder "storage" sudah benar.');
    }
}
}