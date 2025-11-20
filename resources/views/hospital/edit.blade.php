@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 fw-bold">✏ Edit Rumah Sakit</h2>

    <div class="card shadow-lg" style="border-radius: 14px;">
        <div class="card-body p-4">

            <form action="{{ route('hospitals.update', $hospital->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Rumah Sakit -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Rumah Sakit</label>
                    <input type="text" name="nama_rumah_sakit" class="form-control form-control-lg"
                           value="{{ $hospital->nama_rumah_sakit }}" required>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control form-control-lg" rows="3" required>{{ $hospital->alamat }}</textarea>
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text" name="telepon" class="form-control form-control-lg"
                           value="{{ $hospital->telepon }}">
                </div>

                <!-- Kapasitas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control form-control-lg"
                           value="{{ $hospital->kapasitas }}">
                </div>

                <!-- Pasien Dirawat -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pasien Dirawat</label>
                    <input type="number" name="pasien_dirawat" class="form-control form-control-lg"
                           value="{{ $hospital->pasien_dirawat }}">
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('hospitals.index') }}" class="btn btn-secondary btn-lg">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-warning btn-lg px-5">
                        Update Data
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
