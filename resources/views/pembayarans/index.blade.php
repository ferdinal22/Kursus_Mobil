@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Data Pembayaran</h2>
        <a href="{{ route('pembayarans.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Pembayaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Jadwal</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $p)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                            <td>
                                @if($p->jadwal)
                                    {{ $p->jadwal->tanggal_latihan }}<br>
                                    <small class="text-muted">{{ $p->jadwal->jam_mulai }} - {{ $p->jadwal->jam_selesai }}</small>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $p->metode_pembayaran }}</td>
                            <td>Rp{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $p->tanggal_bayar }}</td>
                            <td>
                                @if($p->status == 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($p->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('pembayarans.show', $p->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('pembayarans.edit', $p->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('pembayarans.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin hapus data ini?')" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $pembayarans->links() }}
    </div>
</div>
@endsection
