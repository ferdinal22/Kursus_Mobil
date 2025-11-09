<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Instruktur;
use App\Models\Mobil;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with(['siswa','instruktur','mobil'])->latest()->paginate(20);
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        $instrukturs = Instruktur::where('status','Aktif')->orderBy('nama')->get();
        $mobils = Mobil::where('status','Tersedia')->orderBy('merek')->get();
        return view('jadwal.create', compact('siswas','instrukturs','mobils'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'=>'required|exists:siswas,id',
            'instruktur_id'=>'required|exists:instrukturs,id',
            'mobil_id'=>'required|exists:mobils,id',
            'tanggal_latihan'=>'required|date',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required',
            'status'=>'nullable|in:Terjadwal,Selesai,Dibatalkan'
        ]);

        Jadwal::create($data);
        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        $instrukturs = Instruktur::where('status','Aktif')->orderBy('nama')->get();
        $mobils = Mobil::where('status','Tersedia')->orderBy('merek')->get();
        return view('jadwal.edit', compact('jadwal','siswas','instrukturs','mobils'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $request->validate([
            'siswa_id'=>'required|exists:siswas,id',
            'instruktur_id'=>'required|exists:instrukturs,id',
            'mobil_id'=>'required|exists:mobils,id',
            'tanggal_latihan'=>'required|date',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required',
            'status'=>'nullable|in:Terjadwal,Selesai,Dibatalkan'
        ]);

        $jadwal->update($data);
        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil dihapus.');
    }
}
