@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-success">Tambah Mobil Kursus</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('mobils.store') }}" method="POST">
            @csrf

            {{-- Merek Mobil --}}
            <div class="mb-3">
                <label class="form-label">Merek Mobil</label>
                <input type="text" name="merek" class="form-control" required>
            </div>

            {{-- Plat Nomor --}}
            <div class="mb-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" required>
            </div>

            {{-- Transmisi --}}
            <div class="mb-3">
                <label class="form-label">Transmisi</label>
                <select name="transmisi" class="form-select" required>
                    <option value="Manual">Manual</option>
                    <option value="Matic">Matic</option>
                </select>
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Perawatan">Perawatan</option>
                    <option value="Tidak Tersedia">Tidak Tersedia</option>
                </select>
            </div>

            {{-- Tombol --}}
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mobils.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
