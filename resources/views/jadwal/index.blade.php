@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Jadwal Kursus Mengemudi</h2>
        <a href="{{ route('jadwal.create') }}" class="btn btn-success">+ Tambah Jadwal</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Instruktur</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $jadwal->siswa->nama_lengkap }}</td>
                            <td>{{ $jadwal->instruktur->nama_lengkap }}</td>
                            <td>{{ $jadwal->mobil->nama_mobil }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_latihan)->translatedFormat('d F Y') }}</td>
                            <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                            <td>
                                <span class="badge 
                                    @if($jadwal->status == 'Terjadwal') bg-info 
                                    @elseif($jadwal->status == 'Selesai') bg-success 
                                    @else bg-danger @endif">
                                    {{ $jadwal->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus jadwal ini?')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada jadwal kursus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
