@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Data Instruktur</h2>
        <a href="{{ route('instrukturs.create') }}" class="btn btn-success">+ Tambah Instruktur</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instrukturs as $instruktur)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $instruktur->nama_lengkap }}</td>
                            <td>{{ $instruktur->no_hp }}</td>
                            <td>{{ $instruktur->email }}</td>
                            <td>{{ $instruktur->alamat }}</td>
                            <td>
                                <a href="{{ route('instrukturs.edit', $instruktur->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('instrukturs.destroy', $instruktur->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
