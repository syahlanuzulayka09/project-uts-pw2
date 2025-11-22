@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Tambah Pasien Covid</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('covid.store') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- Nama Pasien -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" name="nama_pasien" class="form-control" required>
                    </div>

                    <!-- Umur -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Umur</label>
                        <input type="number" name="umur" class="form-control" required>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>

                <div class="row">
                    <!-- Status Covid -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Covid</label>
                        <select name="status_covid" class="form-control" required>
                            <option value="Positif">Positif</option>
                            <option value="Negatif">Negatif</option>
                            <option value="Sembuh">Sembuh</option>
                        </select>
                    </div>

                    <!-- Tanggal Periksa -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Periksa</label>
                        <input type="date" name="tanggal_periksa" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('covid.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
