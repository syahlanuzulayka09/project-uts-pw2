@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">📊 Laporan Covid-19</h2>

{{-- FILTER TANGGAL --}}
<form class="row mb-4">
    <div class="col-md-4">
        <label>Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $start }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label>Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $end }}" class="form-control">
    </div>
    <div class="col-md-4 mt-4">
        <button class="btn btn-primary mt-2">Filter</button>
        <a href="{{ route('reportIndex') }}" class="btn btn-secondary mt-2">Reset</a>

    </div>
</form>

{{-- STATISTIK CARD --}}
<div class="row text-center mb-5">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>Total Tes</h4>
                <h2>{{ $totalTes }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>Positif</h4>
                <h2 class="text-danger">{{ $positif }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>Negatif</h4>
                <h2 class="text-success">{{ $negatif }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="card p-4 shadow mb-4" style="max-width: 500px; margin: auto;">
    <h4 class="fw-bold mb-3">📈 Grafik Hasil Tes</h4>
    <canvas id="chartTes"></canvas>
</div>


{{-- TOMBOL EXPORT --}}
<div class="mb-4">
    <a href="{{ route('report.exportPDF') }}" class="btn btn-danger">📄 Export PDF</a>


    <button onclick="window.print()" class="btn btn-dark">🖨 Print</button>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartTes');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Positif', 'Negatif', 'Inkonklusif'],
            datasets: [{
                data: [{{ $positif }}, {{ $negatif }}, {{ $inkonklusif }}],
                backgroundColor: ['#dc3545', '#28a745', '#ffc107']
            }]
        }
    });
</script>
@endsection
