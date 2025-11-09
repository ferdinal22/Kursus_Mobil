@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold text-warning mb-3">Edit Pembayaran</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pembayarans.update', $pembayaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Siswa</label>
                    <select name="siswa_id" class="form-control">
                        @foreach($siswas as $s)
                            <option value="{{ $s->id }}" {{ $pembayaran->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal</label>
                    <select name="jadwal_id" class="form-control">
                        <option value="">-- Tidak ada Jadwal --</option>
                        @foreach($jadwals as $j)
                            <option value="{{ $j->id }}" {{ $pembayaran->jadwal_id == $j->id ? 'selected' : '' }}>
                                {{ $j->siswa->nama_lengkap ?? '-' }} - {{ $j->tanggal_latihan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <input type="text" name="metode_pembayaran" class="form-control" value="{{ $pembayaran->metode_pembayaran }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="{{ $pembayaran->jumlah }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ $pembayaran->tanggal_bayar }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Menunggu" {{ $pembayaran->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Lunas" {{ $pembayaran->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Dibatalkan" {{ $pembayaran->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="text-end">
                    <a href="{{ route('pembayarans.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
