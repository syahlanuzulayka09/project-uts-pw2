@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-3">+ Tambah Hasil Tes</h2>

    <form method="POST" action="{{ route('testresultStore') }}">

        @csrf

        <label>Nama Pasien</label>
        <select name="covid_patient_id" class="form-control mb-3" required>
            <option value="">-- Pilih Pasien --</option>
            @foreach($patients as $p)
                <option value="{{ $p->id }}">{{ $p->nama_pasien }}</option>

            @endforeach
        </select>

        <label>Tanggal Tes</label>
        <input type="date" name="tanggal_tes" class="form-control mb-3" required>

        <label>Hasil Tes</label>
        <select name="hasil_tes" class="form-control mb-3" required>
            <option>Negatif</option>
            <option>Positif</option>
            <option>Inkonklusif</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3"></textarea>

        <button class="btn btn-success">Simpan Hasil Tes</button>

    </form>

</div>
@endsection
