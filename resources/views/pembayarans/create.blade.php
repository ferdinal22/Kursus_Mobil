@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold text-success mb-3">Tambah Pembayaran</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pembayarans.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Siswa</label>
                    <select name="siswa_id" class="form-control">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswas as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal (Opsional)</label>
                    <select name="jadwal_id" class="form-control">
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($jadwals as $j)
                            <option value="{{ $j->id }}">
                                {{ $j->siswa->nama_lengkap ?? '-' }} - {{ $j->tanggal_latihan }} ({{ $j->jam_mulai }} - {{ $j->jam_selesai }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <input type="text" name="metode_pembayaran" class="form-control" placeholder="Tunai / Transfer">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="Menunggu">Menunggu</option>
                            <option value="Lunas">Lunas</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('pembayarans.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
