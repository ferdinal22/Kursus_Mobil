@extends('layouts.app') 

@section('title', 'Ubah Foto Profil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            {{-- Menampilkan pesan error dari Controller (Misal: masalah izin folder) --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show glass-alert animate__animated animate__fadeInDown mb-4">
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card p-4" style="background: #1e293b; color: #f9fafb; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                <div class="card-header border-bottom pb-3 mb-3" style="color: #38bdf8; border-color: rgba(255,255,255,0.1) !important;">
                    <h5 class="m-0"><i class="bi bi-camera-fill me-2"></i> Unggah Foto Profil Baru</h5>
                </div>
                <div class="card-body">
                    
                    {{-- REVISI KRITIS: enctype="multipart/form-data" HARUS ADA --}}
                    <form action="{{ route('profile.update-photo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4 text-center">
                            {{-- Tampilkan Foto Saat Ini --}}
                            @php
                                $user = Auth::user();
                                // Menggunakan profile_photo_url untuk link foto yang benar
                                $photoUrl = $user->profile_photo_url ?? asset('images/default_avatar.png'); 
                            @endphp
                            <img src="{{ $photoUrl }}" alt="Foto Saat Ini" 
                                 class="img-fluid border p-1 mb-2"
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border-color: #06b6d4!important;">
                            <p class="text-muted small">Foto Profil Saat Ini</p>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Pilih File Foto Baru</label>
                            
                            {{-- REVISI KRITIS: name="photo" harus sesuai dengan Controller --}}
                            <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo" name="photo" required>
                            
                            {{-- Tampilkan error validasi dari Controller --}}
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB.</small>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-gradient">
                                <i class="bi bi-upload me-2"></i> Simpan Foto Baru
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection