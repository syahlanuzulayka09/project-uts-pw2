@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-3">📊 Statistik COVID-19</h2>
    <p class="text-muted">Periode: {{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</p>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <small class="text-muted">Total Pasien</small>
                <h3 class="mt-1">{{ $totalPasien }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <small class="text-muted">Positif</small>
                <h3 class="text-danger mt-1">{{ $positif }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <small class="text-muted">Sembuh</small>
                <h3 class="text-success mt-1">{{ $sembuh }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <small class="text-muted">Total Rumah Sakit</small>
                <h3 class="mt-1">{{ $totalRumahSakit }}</h3>
            </div>
        </div>
    </div>

    {{-- Insights --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h6 class="fw-bold">Insight Cepat</h6>
                <p class="mb-1">Perubahan 7 hari terakhir vs 7 hari sebelumnya: 
                    <span class="fw-bold">
                        @if($percentChange > 0)
                            naik {{ $percentChange }}%
                        @elseif($percentChange < 0)
                            turun {{ abs($percentChange) }}%
                        @else
                            stabil
                        @endif
                    </span>
                </p>
                <p class="mb-0">Positivity Rate (semua test): <span class="fw-bold">{{ $positivityRate }}%</span></p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm text-center">
                <small class="text-muted d-block">Total Tes</small>
                <h3 class="mt-1">{{ $totalTes }}</h3>
                <small class="text-muted">(Positif dari test: {{ array_sum($tesPositives ?? []) }})</small>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h6 class="fw-bold">Tren Kasus ({{ $start->format('d M') }} — {{ $end->format('d M') }})</h6>
                <canvas id="trendChart" height="120"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6 class="fw-bold">Distribusi Status Pasien</h6>
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>

    {{-- Hospital capacity --}}
    <div class="card p-3 shadow-sm mb-4">
        <h6 class="fw-bold mb-3">Statistik Kapasitas Rumah Sakit</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Rumah Sakit</th>
                        <th>Kapasitas</th>
                        <th>Pasien Dirawat</th>
                        <th>Sisa</th>
                        <th>Keterisian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hospitals as $h)
                        @php
                            $sisa = max(0, $h->kapasitas - $h->pasien_dirawat);
                            $keterisian = $h->kapasitas > 0 ? round(($h->pasien_dirawat / $h->kapasitas) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>{{ $h->nama_rumah_sakit }}</td>
                            <td>{{ $h->kapasitas }}</td>
                            <td>{{ $h->pasien_dirawat }}</td>
                            <td>{{ $sisa }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div style="width: 150px; margin-right:8px;">
                                        <div class="progress" style="height:10px;">
                                          <div class="progress-bar" role="progressbar" style="width: {{ $keterisian }}%;" aria-valuenow="{{ $keterisian }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $keterisian }}%</small>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // prepare labels & data from controller (blade var -> JS)
    const labels = {!! json_encode($labels) !!};
    const totals = {!! json_encode($totals) !!};
    const positives = {!! json_encode($positives) !!};
    const negatives = {!! json_encode($negatives) !!};
    const sembuhs = {!! json_encode($sembuhs) !!};

    // Trend chart (stacked line)
    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Total Periksa',
                    data: totals,
                    fill: false,
                    tension: 0.2,
                    borderColor: '#0d6efd',
                    backgroundColor: '#0d6efd'
                },
                {
                    label: 'Positif',
                    data: positives,
                    fill: false,
                    tension: 0.2,
                    borderColor: '#dc3545',
                    backgroundColor: '#dc3545'
                },
                {
                    label: 'Sembuh',
                    data: sembuhs,
                    fill: false,
                    tension: 0.2,
                    borderColor: '#198754',
                    backgroundColor: '#198754'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Status pie chart
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Positif','Negatif','Sembuh'],
            datasets: [{
                data: [{{ $positif }}, {{ $negatif }}, {{ $sembuh }}],
                backgroundColor: ['#dc3545','#198754','#0d6efd']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection
