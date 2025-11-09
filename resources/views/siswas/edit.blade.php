@extends('layouts.app')
@section('title','Edit Siswa')

@section('content')
<div class="container py-4">
    <h3>Edit Siswa</h3>
    <form action="{{ route('siswas.update',$siswa->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label>Nama Lengkap</label><input name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" class="form-control" required></div>
            <div class="col-md-6"><label>No HP</label><input name="no_hp" value="{{ $siswa->no_hp }}" class="form-control" required></div>
            <div class="col-md-6"><label>Email</label><input name="email" value="{{ $siswa->email }}" class="form-control"></div>
            <div class="col-md-6"><label>Paket Kursus</label><input name="paket_kursus" value="{{ $siswa->paket_kursus }}" class="form-control"></div>
            <div class="col-md-12"><label>Alamat</label><textarea name="alamat" class="form-control">{{ $siswa->alamat }}</textarea></div>
            <div class="col-md-6"><label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="Laki-laki" {{ $siswa->jenis_kelamin=='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $siswa->jenis_kelamin=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-md-6"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}" class="form-control"></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-gradient">Perbarui</button>
            <a href="{{ route('siswas.index') }}" class="btn btn-outline-light">Kembali</a>
        </div>
    </form>
</div>
@endsection
