@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-5 fw-bold" style="font-size: 2.2rem;">
        📊 Dashboard Pendataan Pasien Covid-19
    </h1>

    <!-- Statistic Cards -->
    <div class="row g-4 justify-content-center">

        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4" style="background: linear-gradient(135deg,#007bff,#4da3ff); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:45px;">👥</div>
                    <h4 class="mt-2">Total Pasien</h4>
                    <h1 class="fw-bold">{{ $totalPasien }}</h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4" style="background: linear-gradient(135deg,#dc3545,#ff6b81); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:45px;">😷</div>
                    <h4 class="mt-2">Pasien Positif</h4>
                    <h1 class="fw-bold">{{ $positif }}</h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4" style="background: linear-gradient(135deg,#198754,#4cd195); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:45px;">🙂</div>
                    <h4 class="mt-2">Pasien Negatif</h4>
                    <h1 class="fw-bold">{{ $negatif }}</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Button Section -->
    <div class="text-center mt-5">
        <a href="{{ route('covid.index') }}" class="btn btn-primary btn-lg px-4 py-2 shadow-sm mx-2">
            📋 Data Pasien
        </a>
        <a href="{{ route('hospitals.index') }}" class="btn btn-dark btn-lg px-4 py-2 shadow-sm mx-2">
            🏥 Data Rumah Sakit
        </a>
        <a href="{{ route('testresultIndex') }}" class="btn btn-success btn-lg px-4 py-2 shadow-sm mx-2">
            🧪 Hasil Tes
        </a>
        <a href="{{ route('reportIndex') }}" class="btn btn-warning btn-lg px-4 py-2 shadow-sm mx-2">
            📑 Laporan
        </a>
        {{-- Tombol ke Notifikasi --}}
    <div class="d-flex justify-content-center mb-4">
        <a href="{{ route('notifikasi') }}" class="btn btn-warning btn-lg fw-bold shadow-sm">
            📢 Lihat Notifikasi & Pengumuman
        </a>
    </div>
    </div>
</div>
@endsection
