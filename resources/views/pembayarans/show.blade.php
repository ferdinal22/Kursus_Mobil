@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Detail Pembayaran
        </div>
        <div class="card-body">
            <p><strong>Nama Siswa:</strong> {{ $pembayaran->siswa->nama_lengkap ?? '-' }}</p>
            <p><strong>Tanggal Bayar:</strong> {{ $pembayaran->tanggal_bayar }}</p>
            <p><strong>Metode:</strong> {{ $pembayaran->metode_pembayaran }}</p>
            <p><strong>Jumlah:</strong> Rp{{ number_format($pembayaran->jumlah, 0, ',', '.') }}</p>
            <p><strong>Status:</strong>
                @if($pembayaran->status == 'Lunas')
                    <span class="badge bg-success">Lunas</span>
                @elseif($pembayaran->status == 'Menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @else
                    <span class="badge bg-danger">Dibatalkan</span>
                @endif
            </p>

            @if($pembayaran->jadwal)
                <hr>
                <h5>Detail Jadwal:</h5>
                <p>{{ $pembayaran->jadwal->tanggal_latihan }} ({{ $pembayaran->jadwal->jam_mulai }} - {{ $pembayaran->jadwal->jam_selesai }})</p>
            @endif

            <div class="text-end">
                <a href="{{ route('pembayarans.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
