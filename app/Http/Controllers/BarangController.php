<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // ✅ PAGINATION + URUT TERBARU
        $barang = $query->latest()->paginate(5);

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric|min:0'
        ]);

        Barang::create($request->all());

        return redirect('/barang')->with('success', 'Barang berhasil ditambah');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();

        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric|min:0'
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect('/barang')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();

        return redirect('/barang')->with('success', 'Data berhasil dihapus');
    }
}