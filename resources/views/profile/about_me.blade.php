{{-- resources/views/profile/about_me.blade.php --}}

@extends('layouts.app') 

@section('title', 'Tentang Afrian Driving School')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card p-4 animate__animated animate__fadeIn" 
                 style="background: #1e293b; color: #f9fafb; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                
                <div class="card-body">
                    <h2 class="mb-4 text-center" style="color: #38bdf8;">
                        <i class="bi bi-info-circle-fill me-2"></i> Tentang Afrian Driving School
                    </h2>
                    
                    <p class="lead text-center">
                        Solusi terintegrasi untuk manajemen kursus mengemudi yang modern dan efisien.
                    </p>
                    
                    <hr style="border-top: 1px solid rgba(255,255,255,0.1);">

                    {{-- BAGIAN FOTO BESAR dan INFO PENGGUNA --}}
                    @auth
                    <div class="text-center mb-5 mt-4">
                        {{-- Logika untuk URL Foto --}}
                        @php
                            // Coba ambil URL foto. Ganti 'profile_photo_url' jika Anda menggunakan kolom lain (misalnya 'avatar').
                            $photoUrl = $user->profile_photo_url ?? asset('images/default_avatar.png'); 
                        @endphp
                        
                        <img src="{{ $photoUrl }}" alt="{{ $user->name }}" 
        class="shadow-lg animate__animated animate__zoomIn" 
        style="
            /* REVISI KRITIS: Menggunakan !important */
             width: 200px !important; 
             height: 200px !important; 
        
             object-fit: cover !important; 
             border-radius: 15% !important; 
             border: 4px solid #8b5cf6 !important; /* Mengganti p-2 dengan border eksplisit */
        
             transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4) !important;
             ">

                        <h3 class="mt-4" style="color: #f9fafb;">Hai, {{ $user->name }}!</h3>
                        <p class="text-center">
                            <i class="bi bi-envelope-fill me-2 text-primary"></i> {{ $user->email }}
                        </p>
                        <p class="text-secondary">
                            <span class="badge bg-gradient-primary" style="background: linear-gradient(135deg, #06b6d4, #8b5cf6);">Administrator Sistem</span>
                            <span class="ms-3 text-sm"><i class="bi bi-calendar-check me-1"></i> Bergabung Sejak: {{ $user->created_at->format('d M Y') }}</span>
                        </p>
                    </div>
                    @endauth
                    
                    <hr style="border-top: 1px solid rgba(255,255,255,0.1);">

                    {{-- BAGIAN INFORMASI APLIKASI (Tidak diubah) --}}
                    <div class="row mt-4">
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3" style="color: #06b6d4;"><i class="bi bi-lightbulb me-2"></i> Visi Kami</h5>
                            <p>Menjadi platform pendidikan mengemudi nomor satu yang menghasilkan pengemudi yang kompeten, aman, dan bertanggung jawab di jalan raya.</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3" style="color: #8b5cf6;"><i class="bi bi-tools me-2"></i> Aplikasi Ini</h5>
                            <p>Aplikasi ini dirancang untuk mempermudah administrasi sekolah, mulai dari penjadwalan, data siswa, hingga pengelolaan akuntansi keuangan yang kompleks (Jurnal, Laporan Laba Rugi, dll).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection