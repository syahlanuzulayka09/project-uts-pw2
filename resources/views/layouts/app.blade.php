<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pendataan Covid-19</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                🏥 Covid-19 Monitoring
            </a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('covid.index') }}">Data Pasien</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hospitals.index') }}">Data Rumah Sakit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('testresultIndex') }}">Test Result</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="{{ route('reportIndex') }}">Report</a>
</li>



                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container py-4">
        @yield('content')
    </div>

</body>
</html>
