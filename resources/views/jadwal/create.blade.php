@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-success">Tambah Jadwal Kursus</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}">{{ $siswa->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Instruktur</label>
                <select name="instruktur_id" class="form-select" required>
                    <option value="">-- Pilih Instruktur --</option>
                    @foreach($instrukturs as $instruktur)
                        <option value="{{ $instruktur->id }}">{{ $instruktur->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Mobil</label>
                <select name="mobil_id" class="form-select" required>
                    <option value="">-- Pilih Mobil --</option>
                    @foreach($mobils as $mobil)
                        <option value="{{ $mobil->id }}">{{ $mobil->nama_mobil }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Tanggal Latihan</label>
                    <input type="date" name="tanggal_latihan" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="Terjadwal">Terjadwal</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
