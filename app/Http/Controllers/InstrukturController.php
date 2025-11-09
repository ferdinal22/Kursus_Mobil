<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Http\Request;

class InstrukturController extends Controller
{
    public function index()
    {
        $instrukturs = Instruktur::latest()->paginate(20);
        return view('instrukturs.index', compact('instrukturs'));
    }

    public function create()
    {
        return view('instrukturs.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'nama'=>'required|string|max:255',
        'no_hp'=>'nullable|string',
        'email'=>'nullable|email|unique:instrukturs,email',
        'alamat'=>'nullable|string',
        'pengalaman_tahun'=>'nullable|integer|min:0',
        'status'=>'nullable|in:Aktif,Tidak Aktif'
    ]);

    Instruktur::create($data);

    return redirect()->route('instrukturs.index')->with('success','Instruktur berhasil ditambahkan.');
}


    public function edit(Instruktur $instrukturs)
    {
        return view('instrukturs.edit', ['instruktur'=>$instrukturs]);
    }

    public function update(Request $request, Instruktur $instrukturs)
    {
        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'no_hp'=>'nullable|string',
            'email'=>"nullable|email|unique:instrukturs,email,{$instrukturs->id}",
            'alamat'=>'nullable|string',
            'pengalaman_tahun'=>'nullable|integer|min:0',
            'status'=>'nullable|in:Aktif,Tidak Aktif'
        ]);

        $instrukturs->update($data);
        return redirect()->route('instrukturs.index')->with('success','Instruktur berhasil diperbarui.');
    }

    public function destroy(Instruktur $instrukturs)
    {
        $instrukturs->delete();
        return redirect()->route('instrukturs.index')->with('success','Instruktur berhasil dihapus.');
    }
}
