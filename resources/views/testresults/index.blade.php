@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-4 fw-bold">🧪 Hasil Tes Covid-19</h1>

    <a href="{{ route('testresultCreate') }}" class="btn btn-primary mb-3">
        + Tambah Hasil Tes
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($results as $result)
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- TAMPILKAN NAMA PASIEN --}} 
                    <h5 class="fw-bold">
                        {{ $result->patient->nama_pasien ?? 'Pasien Tidak Ditemukan' }}
                    </h5>

                    <p class="mb-1">🗓 Tanggal Tes: <b>{{ $result->tanggal_tes }}</b></p>
                    <p class="mb-1">🔍 Hasil: <b>{{ $result->hasil_tes }}</b></p>
                    <p class="mb-2">📄 Catatan: {{ $result->keterangan ?? '-' }}</p>

                    <div class="d-flex justify-content-between">
                        {{-- BUTTON EDIT --}}
                        <a href="{{ route('testresultEdit', $result->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>
                        
                        {{-- BUTTON DELETE --}}
                        <form action="{{ route('testresultDelete', $result->id) }}"
                              method="GET"
                              onsubmit="return confirm('Hapus data hasil tes ini?')">

                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @empty
            <p class="text-muted">Belum ada hasil tes...</p>
        @endforelse
    </div>

</div>
@endsection
