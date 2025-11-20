@extends('layouts.app')

@section('content')

<div class="container py-4">

    <!-- Judul -->
    <h2 class="mb-4" style="font-weight: 700;">
        🏥 Detail Rumah Sakit
    </h2>

    <div class="card shadow-lg" style="border-radius: 14px;">
        <div class="card-body p-4">

            <!-- Nama Rumah Sakit -->
            <h3 class="mb-3" style="font-weight: 800;">
                {{ $hospital->nama_rumah_sakit }}
            </h3>

            <!-- Informasi -->
            <ul class="list-group list-group-flush mb-4">
                
                <li class="list-group-item">
                    <strong>📍 Alamat: </strong>  
                    {{ $hospital->alamat }}
                </li>

                <li class="list-group-item">
                    <strong>☎ Telepon: </strong>  
                    {{ $hospital->telepon ?? '-' }}
                </li>

                <li class="list-group-item">
                    <strong>🛏 Kapasitas: </strong>  
                    {{ $hospital->kapasitas ?? '-' }}
                </li>

                <li class="list-group-item">
                    <strong>👥 Pasien Dirawat: </strong>  
                    {{ $hospital->pasien_dirawat ?? '-' }}
                </li>

            </ul>

            <!-- Tombol Navigasi -->
            <div class="mt-4 d-flex justify-content-between">

                <a href="{{ route('hospitals.index') }}" 
                   class="btn btn-secondary"
                   style="padding: 8px 18px;">
                    ← Kembali
                </a>

                <div class="d-flex gap-2">

                    <a href="{{ route('hospitals.edit', $hospital->id) }}" 
                       class="btn btn-warning"
                       style="padding: 8px 18px;">
                        ✏ Edit
                    </a>

                    <form action="{{ route('hospitals.destroy', $hospital->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" 
                                class="btn btn-danger"
                                style="padding: 8px 18px;">
                            🗑 Hapus
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
