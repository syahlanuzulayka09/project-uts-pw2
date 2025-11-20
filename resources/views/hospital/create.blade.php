@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 fw-bold">➕ Tambah Rumah Sakit</h2>

    <div class="card shadow-lg" style="border-radius: 14px;">
        <div class="card-body p-4">

            <form action="{{ route('hospitals.store') }}" method="POST">
                @csrf

                <!-- Nama Rumah Sakit -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Rumah Sakit</label>
                    <input type="text" name="nama_rumah_sakit" class="form-control form-control-lg" 
                           placeholder="Masukkan nama rumah sakit" required>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control form-control-lg" rows="3"
                              placeholder="Masukkan alamat rumah sakit" required></textarea>
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text" name="telepon" class="form-control form-control-lg" 
                           placeholder="Masukkan nomor telepon (opsional)">
                </div>

                <!-- Kapasitas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control form-control-lg"
                           placeholder="Berapa kapasitas tempat tidur?">
                </div>

                <!-- Pasien Dirawat -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pasien Dirawat</label>
                    <input type="number" name="pasien_dirawat" class="form-control form-control-lg"
                           placeholder="Jumlah pasien yang dirawat saat ini">
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('hospitals.index') }}" class="btn btn-secondary btn-lg">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
