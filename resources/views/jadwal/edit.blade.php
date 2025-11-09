@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4 text-warning">Edit Jadwal Kursus</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ $jadwal->siswa_id == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Instruktur</label>
                <select name="instruktur_id" class="form-select" required>
                    @foreach($instrukturs as $instruktur)
                        <option value="{{ $instruktur->id }}" {{ $jadwal->instruktur_id == $instruktur->id ? 'selected' : '' }}>
                            {{ $instruktur->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Mobil</label>
                <select name="mobil_id" class="form-select" required>
                    @foreach($mobils as $mobil)
                        <option value="{{ $mobil->id }}" {{ $jadwal->mobil_id == $mobil->id ? 'selected' : '' }}>
                            {{ $mobil->nama_mobil }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Tanggal Latihan</label>
                    <input type="date" name="tanggal_latihan" value="{{ $jadwal->tanggal_latihan }}" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ $jadwal->jam_mulai }}" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ $jadwal->jam_selesai }}" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="Terjadwal" {{ $jadwal->status == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="Selesai" {{ $jadwal->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ $jadwal->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
