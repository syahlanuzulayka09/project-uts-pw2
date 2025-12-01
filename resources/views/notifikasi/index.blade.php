@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 text-center">Notifikasi & Pengumuman Covid-19</h2>

    <div class="alert alert-warning">
        <strong>⚠ Update Protokol Kesehatan:</strong>
        Selalu gunakan masker di area umum, jaga jarak minimal 1 meter, dan cuci tangan secara rutin.
    </div>

    <div class="alert alert-info">
        <strong>📢 Informasi Vaksinasi:</strong>
        Jadwal vaksin Covid-19 tersedia di setiap rumah sakit mulai Senin–Jumat pukul 08:00–15:00.
    </div>

    <div class="alert alert-danger">
        <strong>🚨 Data Darurat:</strong>
        Lonjakan kasus positif meningkat minggu ini. Segera pastikan rumah sakit memperbarui kapasitas ruang rawat!
    </div>

    <div class="alert alert-success">
        <strong>📄 Pemberitahuan Penting:</strong>
        Seluruh admin wajib memastikan data hasil tes terbaru telah diinput setiap harinya sebelum pukul 21:00 WIB.
    </div>

    <p class="mt-3 text-muted text-center">
        Halaman ini digunakan sebagai pusat informasi internal bagi admin dalam pengelolaan data Covid-19.
    </p>

</div>
@endsection
