<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()->paginate(20);
        return view('siswas.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap'=>'required|string|max:255',
            'no_hp'=>'required|string|max:30',
            'email'=>'nullable|email|unique:siswas,email',
            'alamat'=>'nullable|string',
            'jenis_kelamin'=>'nullable|in:Laki-laki,Perempuan',
            'tanggal_lahir'=>'nullable|date',
            'paket_kursus'=>'nullable|string',
        ]);

        Siswa::create($data);
        return redirect()->route('siswas.index')->with('success','Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswas)
    {
        return view('siswas.edit', ['siswa'=>$siswas]);
    }

    public function update(Request $request, Siswa $siswas)
    {
        $data = $request->validate([
            'nama_lengkap'=>'required|string|max:255',
            'no_hp'=>'required|string|max:30',
            'email'=>"nullable|email|unique:siswas,email,{$siswas->id}",
            'alamat'=>'nullable|string',
            'jenis_kelamin'=>'nullable|in:Laki-laki,Perempuan',
            'tanggal_lahir'=>'nullable|date',
            'paket_kursus'=>'nullable|string',
        ]);

        $siswas->update($data);
        return redirect()->route('siswas.index')->with('success','Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswas)
    {
        $siswas->delete();
        return redirect()->route('siswas.index')->with('success','Siswa berhasil dihapus.');
    }
}
