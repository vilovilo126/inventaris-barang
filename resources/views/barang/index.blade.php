@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-2xl font-bold mb-4">Data Barang</h2>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="bg-green-200 p-3 mb-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH + BUTTON --}}
    <div class="flex justify-between items-center mb-4">

    <input type="text" id="search"
           placeholder="🔍 Cari barang..."
           class="border px-4 py-2 rounded-lg w-64 shadow-sm focus:ring focus:ring-blue-200">

    <a href="/barang/create"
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
                <th class="p-3 text-left">Nama Barang</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-left">Stok</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody id="table-body">

            @forelse($barang as $b)
            <tr class="border-b hover:bg-gray-50 transition">

                <td class="p-3">
                    {{ $loop->iteration + ($barang->currentPage()-1)*$barang->perPage() }}
                </td>

                <td class="p-3 font-medium">{{ $b->nama_barang }}</td>

                <td class="p-3">
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                        {{ $b->kategori->nama_kategori ?? '-' }}
                    </span>
                </td>

                <td class="p-3">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $b->stok < 5 ? 'bg-red-200 text-red-700' : 'bg-green-200 text-green-700' }}">
                        {{ $b->stok }}
                    </span>
                </td>

                <td class="p-3 text-center space-x-1">

                    <a href="/barang/{{ $b->id }}/edit"
                       class="bg-yellow-400 px-3 py-1 rounded text-white hover:bg-yellow-500">
                        Edit
                    </a>

                    <form action="/barang/{{ $b->id }}" method="POST" class="inline">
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
                <td colspan="5" class="text-center p-4 text-gray-500">
                    Data kosong
                </td>
            </tr>
            @endforelse

        </tbody>

    </table>

</div>
    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $barang->withQueryString()->links() }}
    </div>

</div>

{{-- LIVE SEARCH SCRIPT --}}
<script>
let timeout = null;

document.getElementById('search').addEventListener('keyup', function() {
    clearTimeout(timeout);

    let keyword = this.value;

    timeout = setTimeout(() => {
        fetch(`/barang?search=${keyword}`)
            .then(res => res.text())
            .then(data => {
                let parser = new DOMParser();
                let htmlDoc = parser.parseFromString(data, 'text/html');

                document.getElementById('table-body').innerHTML =
                    htmlDoc.querySelector('#table-body').innerHTML;
            });
    }, 300);
});
</script>

@endsection