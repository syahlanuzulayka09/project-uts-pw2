@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-4">📄 Detail Hasil Tes</h2>

    <div class="card shadow-sm p-4" style="border-radius: 12px;">
        <h4>{{ $result->patient->nama }}</h4>

        <p class="mt-3"><b>ID Pasien:</b> {{ $result->covid_patient_id }}</p>
        <p><b>Tanggal Tes:</b> {{ $result->tanggal_tes }}</p>
        <p><b>Hasil:</b> {{ $result->hasil_tes }}</p>
        <p><b>Keterangan:</b> {{ $result->keterangan ?? '-' }}</p>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('test-results.edit', $result->id) }}" class="btn btn-warning">Edit</a>

            <form action="{{ route('test-results.destroy', $result->id) }}" method="POST"
                  onsubmit="return confirm('Hapus hasil tes ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Hapus</button>
            </form>

            <a href="{{ route('test-results.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

</div>
@endsection
