<?php

namespace App\Http\Controllers;

use App\Models\AlatMedis;
use Illuminate\Http\Request;

class AlatMedisController extends Controller
{
    public function index()
    {
        $alat = AlatMedis::orderBy('created_at', 'desc')->get();

        return view('alat-medis.index', [
            'alat' => $alat
        ]);
    }

    public function show($id)
    {
        $alat = AlatMedis::findOrFail($id);

        return view('alat-medis.show', compact('alat'));
    }

    public function create()
    {
        return view('alat-medis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required',
            'nama_alat' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric'
        ]);

        AlatMedis::create([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()->route('alat-medis.index')
                         ->with('success', 'Data alat berhasil ditambahkan.');
    }
}
