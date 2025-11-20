<!DOCTYPE html>
<html>
<head>
    <title>Dashboard COVID</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 40px; }
        h1 { text-align: center; color: #333; }
        .cards { display: flex; justify-content: center; gap: 20px; margin-top: 30px; }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            width: 200px;
            text-align: center;
        }
        .card h2 { margin: 10px 0; color: #555; }
        a { display: block; text-align: center; margin-top: 40px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <h1>Dashboard Pendataan Pasien COVID-19</h1>

    <div class="cards">
        <div class="card">
            <h2>Total Pasien</h2>
            <p><strong>{{ $totalPasien }}</strong></p>
        </div>
        <div class="card">
            <h2>Positif</h2>
            <p><strong>{{ $positif }}</strong></p>
        </div>
        <div class="card">
            <h2>Negatif</h2>
            <p><strong>{{ $negatif }}</strong></p>
        </div>
        <div class="card">
            <h2>Sembuh</h2>
            <p><strong>{{ $sembuh }}</strong></p>
        </div>
    </div>

    <a href="{{ route('covid.index') }}">Lihat Daftar Pasien</a>
</body>
</html>
