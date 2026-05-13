<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Illuminate\Http\Request;

class LansiaController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $data = Lansia::all();

        return view('lansia.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('lansia.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        Lansia::create([
        'nik' => $request->nik,
        'nama' => $request->nama,
        'umur' => $request->umur,
        'alamat' => $request->alamat,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        ]);

        return redirect('/lansia')
        ->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($uuid)
    {
        $data = Lansia::findOrFail($uuid);

        return view('lansia.edit', compact('data'));
    }

    // UPDATE
    public function update(Request $request, $id)
{
    $data = Lansia::find($id);

    $data->update([
        'nik' => $request->nik,
        'nama' => $request->nama,
        'umur' => $request->umur,
        'alamat' => $request->alamat,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);

    return redirect('/lansia');
}
    // HAPUS
    public function destroy($uuid)
    {
        Lansia::findOrFail($uuid)->delete();

        return back()
        ->with('success', 'Data berhasil dihapus');
    }
}