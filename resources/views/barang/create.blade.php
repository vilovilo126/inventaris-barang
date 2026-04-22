@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-xl font-bold mb-4">Tambah Barang</h2>

    @if($errors->any())
    <div class="bg-red-200 p-2 mb-3">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="/barang">
        @csrf

        <input type="text" name="nama_barang"
               value="{{ old('nama_barang') }}"
               placeholder="Nama Barang"
               class="border p-2 mb-2 w-full">

        @error('nama_barang')
            <div class="text-red-500 text-sm mb-2">{{ $message }}</div>
        @enderror

        <select name="kategori_id" class="border p-2 mb-2 w-full">
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}"
                    {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>

        @error('kategori_id')
            <div class="text-red-500 text-sm mb-2">{{ $message }}</div>
        @enderror

        <input type="number" name="stok"
               value="{{ old('stok') }}"
               placeholder="Stok"
               class="border p-2 mb-2 w-full">

        @error('stok')
            <div class="text-red-500 text-sm mb-2">{{ $message }}</div>
        @enderror

        <button class="bg-blue-500 text-white px-3 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection