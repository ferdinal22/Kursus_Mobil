@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-warning">Edit Instruktur</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('instrukturs.update', $instruktur->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $instruktur->nama_lengkap }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" value="{{ $instruktur->no_hp }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $instruktur->email }}" class="form-control">
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ $instruktur->alamat }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('instrukturs.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
