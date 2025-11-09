@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-warning">Edit Data Mobil</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('mobils.update', $mobil->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Mobil</label>
                <input type="text" name="nama_mobil" value="{{ $mobil->nama_mobil }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Plat Nomor</label>
                <input type="text" name="plat_nomor" value="{{ $mobil->plat_nomor }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Transmisi</label>
                <select name="transmisi" class="form-select">
                    <option value="manual" {{ $mobil->transmisi == 'manual' ? 'selected' : '' }}>Manual</option>
                    <option value="matic" {{ $mobil->transmisi == 'matic' ? 'selected' : '' }}>Matic</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="Tersedia" {{ $mobil->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Digunakan" {{ $mobil->status == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('mobils.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
