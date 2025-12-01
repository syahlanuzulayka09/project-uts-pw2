@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="fw-bold mb-4">💉 Informasi Vaksin Covid-19</h2>

    <!-- 1. Manfaat Vaksin -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">Kenapa Vaksin Itu Penting?</h4>
            <p class="text-secondary">
                Vaksinasi Covid-19 membantu meningkatkan kekebalan tubuh, mengurangi risiko gejala berat,
                dan menurunkan kemungkinan penularan ke orang lain.
            </p>
            <ul>
                <li>Mengurangi resiko terkena Covid parah</li>
                <li>Meningkatkan imunitas kelompok</li>
                <li>Melindungi orang rentan seperti lansia dan anak-anak</li>
            </ul>
        </div>
    </div>

    <!-- 2. Jenis Vaksin -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">Jenis Vaksin yang Umum Digunakan</h4>
            <ul>
                <li>Sinovac</li>
                <li>AstraZeneca</li>
                <li>Pfizer</li>
                <li>Moderna (Booster)</li>
            </ul>
        </div>
    </div>

    <!-- 3. Jadwal Vaksin -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">Jadwal Vaksinasi</h4>
            <p class="text-secondary">
                Berikut adalah jadwal umum vaksinasi yang dapat diikuti oleh masyarakat.
            </p>
            <ul>
                <li>Senin – Jumat : 08.00 – 15.00</li>
                <li>Sabtu : 08.00 – 12.00</li>
                <li>Minggu & Hari Libur : Tutup</li>
            </ul>
        </div>
    </div>

    <!-- 4. Lokasi Vaksin -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">Lokasi Pusat Vaksin Terdekat</h4>
            <ul>
                <li>Puskesmas Kota Baru</li>
                <li>RSUD Jambi</li>
                <li>RS Siloam Hospitals Jambi</li>
                <li>Posko Vaksin Lapangan Merdeka</li>
            </ul>
        </div>
    </div>

    <!-- 5. Informasi Booster -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">Informasi Booster</h4>
            <p class="text-secondary">
                Booster diberikan minimal 6 bulan setelah vaksin dosis kedua.
            </p>
            <ul>
                <li>Booster 1 : Pfizer / Moderna</li>
                <li>Booster 2 : Prioritas tenaga medis & lansia</li>
            </ul>
        </div>
    </div>

    <!-- 6. Catatan -->
    <div class="alert alert-info mt-4">
        Untuk informasi lebih detail, admin dapat menghubungi Dinas Kesehatan Jambi.
    </div>

</div>

@endsection
