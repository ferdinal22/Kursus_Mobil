<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['siswa', 'jadwal'])->latest()->paginate(10);
        return view('pembayarans.index', compact('pembayarans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        $jadwals = Jadwal::with('siswa')->orderBy('tanggal_latihan', 'desc')->get();
        return view('pembayarans.create', compact('siswas', 'jadwals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'jadwal_id' => 'nullable|exists:jadwal,id',
            'metode_pembayaran' => 'required|string|max:50',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:Menunggu,Lunas,Dibatalkan',
        ]);

        Pembayaran::create($data);
        return redirect()->route('pembayarans.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        $jadwals = Jadwal::with('siswa')->orderBy('tanggal_latihan', 'desc')->get();
        return view('pembayarans.edit', compact('pembayaran', 'siswas', 'jadwals'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'jadwal_id' => 'nullable|exists:jadwal,id',
            'metode_pembayaran' => 'required|string|max:50',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:Menunggu,Lunas,Dibatalkan',
        ]);

        $pembayaran->update($data);
        return redirect()->route('pembayarans.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('pembayarans.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
}
