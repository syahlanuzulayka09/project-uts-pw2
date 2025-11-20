@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4>Edit Data Pasien COVID-19</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('covid.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Pasien --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Pasien</label>
                    <input type="text" name="nama_pasien" class="form-control" 
                           value="{{ $pasien->nama_pasien }}" required>
                </div>

                {{-- Umur --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Umur</label>
                    <input type="number" name="umur" class="form-control" 
                           value="{{ $pasien->umur }}" required>
                </div>

                {{-- Jenis Kelamin --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" {{ $pasien->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $pasien->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ $pasien->alamat }}</textarea>
                </div>

                {{-- Status COVID --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Status COVID</label>
                    <select name="status_covid" class="form-select" required>
                        <option value="Positif" {{ $pasien->status_covid == 'Positif' ? 'selected' : '' }}>Positif</option>
                        <option value="Negatif" {{ $pasien->status_covid == 'Negatif' ? 'selected' : '' }}>Negatif</option>
                        <option value="Sembuh" {{ $pasien->status_covid == 'Sembuh' ? 'selected' : '' }}>Sembuh</option>
                    </select>
                </div>

                {{-- Tanggal Periksa --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_periksa" class="form-control" 
                           value="{{ $pasien->tanggal_periksa }}" required>
                </div>

                <div class="text-end">
                    <a href="{{ route('covid.index') }}" class="btn btn-secondary px-4">Kembali</a>
                    <button type="submit" class="btn btn-warning text-white px-4">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
