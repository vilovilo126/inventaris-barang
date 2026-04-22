<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
{
    $kategori = Kategori::all();
    return view('kategori.index', compact('kategori'));
}

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'nama_kategori' => 'required|min:3'
], [
    'nama_kategori.required' => 'Nama kategori wajib diisi!',
    'nama_kategori.min' => 'Minimal 3 huruf!'
]);

        Kategori::create($request->all());

        return redirect('/kategori')->with('success', 'Kategori berhasil ditambah');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());

        return redirect('/kategori')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();

        return redirect('/kategori')->with('success', 'Kategori berhasil dihapus');
    }
}