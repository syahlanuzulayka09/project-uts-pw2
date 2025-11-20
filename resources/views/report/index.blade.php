@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">
        📊 <strong>Laporan COVID-19</strong>
    </h1>

    <div class="row g-4">

        <!-- Total Pasien -->
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>Total Pasien</h5>
                    <h2 class="text-primary">{{ $totalPasien }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Rumah Sakit -->
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>Total Rumah Sakit</h5>
                    <h2 class="text-dark">{{ $totalRS }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Hasil Tes -->
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>Total Hasil Tes</h5>
                    <h2 class="text-secondary">{{ $totalTes }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4 mt-3">

        <!-- Kasus Positif -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>Kasus Positif</h5>
                    <h2 class="text-danger">{{ $positif }}</h2>
                </div>
            </div>
        </div>

        <!-- Kasus Negatif -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h5>Kasus Negatif</h5>
                    <h2 class="text-success">{{ $negatif }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
