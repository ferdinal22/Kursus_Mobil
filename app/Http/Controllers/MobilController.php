<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::latest()->paginate(20);
        return view('mobils.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobils.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plat_nomor'=>'required|string|unique:mobils,plat_nomor',
            'merek'=>'required|string',
            'model'=>'nullable|string',
            'tahun'=>'nullable|digits:4|integer',
            'transmisi'=>'required|in:Manual,Matic',
            'status'=>'nullable|in:Tersedia,Perawatan,Tidak Tersedia'
        ]);

        Mobil::create($data);
        return redirect()->route('mobils.index')->with('success','Mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobils)
    {
        return view('mobils.edit', ['mobil'=>$mobils]);
    }

    public function update(Request $request, Mobil $mobils)
    {
        $data = $request->validate([
            'plat_nomor'=>"required|string|unique:mobils,plat_nomor,{$mobils->id}",
            'merek'=>'required|string',
            'model'=>'nullable|string',
            'tahun'=>'nullable|digits:4|integer',
            'transmisi'=>'required|in:Manual,Matic',
            'status'=>'nullable|in:Tersedia,Perawatan,Tidak Tersedia'
        ]);

        $mobils->update($data);
        return redirect()->route('mobils.index')->with('success','Mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobils)
    {
        $mobils->delete();
        return redirect()->route('mobils.index')->with('success','Mobil berhasil dihapus.');
    }
}
