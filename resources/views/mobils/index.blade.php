@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Data Mobil Kursus</h2>
        <a href="{{ route('mobils.create') }}" class="btn btn-success">+ Tambah Mobil</a>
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
                        <th>Nama Mobil</th>
                        <th>Plat Nomor</th>
                        <th>Transmisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mobils as $mobil)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mobil->merek }}</td>
                            <td>{{ $mobil->plat_nomor }}</td>
                            <td>{{ ucfirst($mobil->transmisi) }}</td>
                            <td>
                                <span class="badge {{ $mobil->status == 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $mobil->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('mobils.edit', $mobil->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('mobils.destroy', $mobil->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data mobil.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
