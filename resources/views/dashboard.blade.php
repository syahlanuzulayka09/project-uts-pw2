@extends('layouts.app')

@section('content')
<h1 class="text-center mb-4">📊 Dashboard Pendataan Pasien Covid-19</h1>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-bg-primary shadow">
            <div class="card-body text-center">
                <h4>Total Pasien</h4>
                <h2>{{ $totalPasien }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-danger shadow">
            <div class="card-body text-center">
                <h4>Pasien Positif</h4>
                <h2>{{ $positif }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-success shadow">
            <div class="card-body text-center">
                <h4>Pasien Negatif</h4>
                <h2>{{ $negatif }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="text-center mt-5">
    <a href="{{ route('covid.index') }}" class="btn btn-primary btn-lg me-2">
        📋 Lihat Data Pasien
    </a>

    <a href="{{ route('hospitals.index') }}" class="btn btn-outline-dark btn-lg me-2">
        🏥 Lihat Data Rumah Sakit
    </a>

    <a href="{{ route('testresultIndex') }}" class="btn btn-primary btn-lg me-2">
        🧪 Lihat Hasil Tes
    </a>

    <a href="{{ route('reportIndex') }}" class="btn btn-warning btn-lg ms-2">
        📑 Lihat Laporan
    </a>
</div>
@endsection
