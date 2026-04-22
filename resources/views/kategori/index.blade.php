@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-2xl font-bold mb-0">Data Kategori</h2>
    {{-- ALERT --}}
    @if(session('success'))
        <div class="bg-green-200 p-3 mb-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- BUTTON --}}
    <div class="flex justify-end mb-4">
        <a href="/kategori/create"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            + Tambah
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama Kategori</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kategori as $k)
                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="p-3">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-3 font-medium">
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                            {{ $k->nama_kategori }}
                        </span>
                    </td>

                    <td class="p-3 text-center space-x-1">

                        <a href="/kategori/{{ $k->id }}/edit"
                           class="bg-yellow-400 px-3 py-1 rounded text-white hover:bg-yellow-500">
                            Edit
                        </a>

                        <form action="/kategori/{{ $k->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 px-3 py-1 rounded text-white hover:bg-red-600"
                                onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="3" class="text-center p-4 text-gray-500">
                        Data kosong
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection