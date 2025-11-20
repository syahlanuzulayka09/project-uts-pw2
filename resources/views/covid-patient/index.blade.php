@extends('layouts.app')

@section('content')
<h1 class="mb-4">Daftar Pasien Covid</h1>

<a href="{{ route('covid.create') }}" class="btn btn-success mb-3">+ Tambah Pasien</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-secondary">
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>Tanggal Periksa</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pasiens as $index => $pasien)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $pasien->nama_pasien }}</td>
            <td>{{ $pasien->umur }}</td>
            <td>{{ $pasien->jenis_kelamin }}</td>
            <td>{{ $pasien->alamat }}</td>
            <td>{{ $pasien->status_covid }}</td>
            <td>{{ $pasien->tanggal_periksa }}</td>
            <td>
                <a href="{{ route('covid.show', $pasien->id) }}" class="btn btn-info btn-sm">Lihat</a>
                <a href="{{ route('covid.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('covid.destroy', $pasien->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
