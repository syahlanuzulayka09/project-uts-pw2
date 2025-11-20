@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h3 class="mb-0">Detail Data Pasien COVID-19</h3>
        </div>

        <div class="card-body px-5 py-4">
            <table class="table table-striped table-hover align-middle">
                <tbody>
                    <tr>
                        <th width="30%">Nama Pasien</th>
                        <td>{{ $pasien->nama_pasien ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Umur</th>
                        <td>{{ $pasien->umur ? $pasien->umur . ' tahun' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $pasien->jenis_kelamin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pasien->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status COVID</th>
                        <td>
                            @if($pasien->status_covid == 'Positif')
                                <span class="badge bg-danger px-3 py-2">Positif</span>
                            @elseif($pasien->status_covid == 'Negatif')
                                <span class="badge bg-success px-3 py-2">Negatif</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2">{{ $pasien->status_covid ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Periksa</th>
                        <td>{{ \Carbon\Carbon::parse($pasien->tanggal_periksa)->format('d M Y') ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('covid.index') }}" class="btn btn-outline-secondary">
                    ← Kembali ke Daftar
                </a>

                <div>
                    <a href="{{ route('covid.edit', $pasien->id) }}" class="btn btn-warning me-2">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('covid.destroy', $pasien->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
