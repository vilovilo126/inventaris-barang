@extends('layouts.app')

@section('content')

<div class="p-6">

    <h2 class="text-2xl font-bold mb-6">Dashboard Inventaris</h2>

    {{-- CARD STATISTIK --}}
    <div class="grid grid-cols-3 gap-4 mb-6">

        <div class="bg-blue-500 text-white p-4 rounded shadow">
            <h3>Total Barang</h3>
            <p class="text-2xl font-bold">{{ $totalBarang }}</p>
        </div>

        <div class="bg-green-500 text-white p-4 rounded shadow">
            <h3>Total Kategori</h3>
            <p class="text-2xl font-bold">{{ $totalKategori }}</p>
        </div>

        <div class="bg-yellow-500 text-white p-4 rounded shadow">
            <h3>Total Stok</h3>
            <p class="text-2xl font-bold">{{ $totalStok }}</p>
        </div>

    </div>

    {{-- CHART --}}
    <div class="bg-white p-4 rounded shadow">
        <h3 class="mb-4 font-bold">Grafik Barang per Kategori</h3>

        <canvas id="chart"></canvas>
    </div>

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = [
    @foreach($kategori as $k)
        "{{ $k->nama_kategori }}",
    @endforeach
];

const data = [
    @foreach($kategori as $k)
        {{ $k->barang_count }},
    @endforeach
];

const colors = [
    '#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#14B8A6'
];

// BAR CHART
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Barang',
            data: data,
            backgroundColor: colors,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        animation: {
            duration: 1000
        }
    }
});

// PIE CHART
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: colors
        }]
    }
});
</script>

@endsection