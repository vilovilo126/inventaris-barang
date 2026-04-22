<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        // total barang
        $totalBarang = Barang::count();

        // total kategori
        $totalKategori = Kategori::count();

        // stok rendah
        $stokRendah = Barang::where('stok', '<', 5)->get();

        // stok semua barang
        $totalStok = Barang::sum('stok');

        // data chart (jumlah barang per kategori)
        $kategori = Kategori::withCount('barang')->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalStok',
            'kategori',
            'stokRendah'
        ));
    }
}