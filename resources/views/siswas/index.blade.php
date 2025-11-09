@extends('layouts.app')
@section('title','Daftar Siswa')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Siswa</h3>
        <a href="{{ route('siswas.create') }}" class="btn btn-gradient">+ Tambah Siswa</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success glass-alert">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr><th>#</th><th>Nama</th><th>No HP</th><th>Email</th><th>Paket</th><th>Aksi</th></tr>
                </thead>
                <tbody class="text-center">
                @forelse($siswas as $s)
                    <tr>
                        <td>{{ $loop->iteration + ($siswas->currentPage()-1)*$siswas->perPage() }}</td>
                        <td>{{ $s->nama_lengkap }}</td>
                        <td>{{ $s->no_hp }}</td>
                        <td>{{ $s->email }}</td>
                        <td>{{ $s->paket_kursus }}</td>
                        <td>
                            <a href="{{ route('siswas.edit',$s->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('siswas.destroy',$s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>

            <div class="mt-3">
                {{ $siswas->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
