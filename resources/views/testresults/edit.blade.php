@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-3">✏️ Edit Hasil Tes</h2>

    <form method="POST"action="{{ route('testresultUpdate', $result->id) }}"
>
      
    @csrf
        @method('PUT')

        <label>Nama Pasien</label>
        <select name="covid_patient_id" class="form-control mb-3" required>
            @foreach($patients as $p)
                <option value="{{ $p->id }}" 
    {{ $p->id == $result->covid_patient_id ? 'selected' : '' }}>
    {{ $p->nama_pasien }}
</option>

            @endforeach
        </select>

        <label>Tanggal Tes</label>
        <input type="date" name="tanggal_tes"
               class="form-control mb-3"
               value="{{ $result->tanggal_tes }}" required>

        <label>Hasil Tes</label>
        <select name="hasil_tes" class="form-control mb-3" required>
            <option {{ $result->hasil_tes == 'Negatif' ? 'selected' : '' }}>Negatif</option>
            <option {{ $result->hasil_tes == 'Positif' ? 'selected' : '' }}>Positif</option>
            <option {{ $result->hasil_tes == 'Inkonklusif' ? 'selected' : '' }}>Inkonklusif</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3">{{ $result->keterangan }}</textarea>

        <button class="btn btn-warning">Perbarui</button>
        <a href="{{ route('testresultIndex') }}" class="btn btn-secondary">Batal</a>


    </form>

</div>
@endsection
