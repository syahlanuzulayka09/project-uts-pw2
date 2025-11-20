@extends('layouts.app')

@section('content')

<style>
    .hospital-card {
        border-radius: 16px;
        transition: 0.25s;
    }
    .hospital-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    .hospital-header {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0A58CA;
    }
    .info-label {
        font-weight: 600;
    }
</style>

<div class="container py-4">

    <h1 class="mb-4 fw-bold" style="color:#0A58CA;">
        🏥 Daftar Rumah Sakit
    </h1>

    <!-- Tombol Tambah Rumah Sakit -->
    <a href="{{ route('hospitals.create') }}" 
       class="btn btn-primary btn-lg mb-4"
       style="border-radius: 10px;">
        + Tambah Rumah Sakit
    </a>

    <!-- Row daftar -->
    <div class="row">
        @forelse ($hospitals as $hospital)

        <div class="col-md-4 mb-4">
            <div class="card hospital-card shadow-sm">

                <div class="card-body">

                    <!-- Nama Rumah Sakit -->
                    <h4 class="hospital-header mb-2">
                        {{ $hospital->nama_rumah_sakit }}
                    </h4>

                    <!-- Alamat -->
                    <p class="text-muted mb-2">
                        📍 {{ $hospital->alamat }}
                    </p>

                    <!-- Telepon -->
                    <p class="mb-1">
                        ☎ <span class="info-label">Telepon:</span> 
                        {{ $hospital->telepon ?? '-' }}
                    </p>

                    <!-- Kapasitas -->
                    <p class="mb-1">
                        🛏 <span class="info-label">Kapasitas:</span> 
                        {{ $hospital->kapasitas ?? '-' }} tempat tidur
                    </p>

                    <!-- Pasien Dirawat -->
                    <p class="mb-3">
                        👥 <span class="info-label">Pasien dirawat:</span> 
                        {{ $hospital->pasien_dirawat ?? '-' }}
                    </p>

                    <!-- Tombol aksi -->
                    <div class="d-flex justify-content-between">

                        <!-- Show -->
                        <a href="{{ route('hospitals.show', $hospital->id) }}"
                           class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <!-- Edit -->
                        <a href="{{ route('hospitals.edit', $hospital->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('hospitals.destroy', $hospital->id) }}" 
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>
            </div>
        </div>

        @empty
            <p class="text-muted">Tidak ada data rumah sakit.</p>
        @endforelse
    </div>

</div>

@endsection
