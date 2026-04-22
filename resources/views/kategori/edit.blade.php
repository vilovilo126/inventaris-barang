@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-xl font-bold mb-4">Edit Kategori</h2>

    @if($errors->any())
        <div class="bg-red-200 p-2 mb-3">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/kategori/{{ $kategori->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="nama_kategori"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
               class="border p-2 w-full mb-3">

        @error('nama_kategori')
            <div class="text-red-500 text-sm mb-2">{{ $message }}</div>
        @enderror

        <button class="bg-yellow-500 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>

@endsection