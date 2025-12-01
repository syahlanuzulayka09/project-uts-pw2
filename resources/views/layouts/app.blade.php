<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pendataan Covid-19</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            background: #f5f7fa;
            transition: 0.3s;
        }p

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #1f2937;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
            color: white;
            transition: 0.3s;
            overflow: hidden;
        }

        /* Sidebar collapsed */
        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar .brand {
            font-size: 18px;
            font-weight: bold;
            padding: 10px 25px;
            white-space: nowrap;
        }

        .sidebar.collapsed .brand span {
            display: none;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            font-size: 15px;
            color: #e5e7eb;
            text-decoration: none;
            margin-bottom: 5px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #374151;
            border-radius: 8px;
            color: white;
        }

        .sidebar.collapsed a span {
            display: none;
        }

        .sidebar.collapsed a {
            justify-content: center;
        }

        /* Content */
        .main-content {
            margin-left: 260px;
            padding: 25px;
            width: 100%;
            transition: 0.3s;
        }

        .main-content.collapsed {
            margin-left: 80px;
        }

        /* Hamburger */
        .toggle-btn {
            position: fixed;
            left: 270px;
            top: 15px;
            z-index: 999;
            background: #1f2937;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .collapsed-btn {
            left: 90px !important;
        }
    </style>
</head>

<body>

    <!-- BUTTON COLLAPSE -->
    <button id="toggleSidebar" class="toggle-btn">☰</button>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
        <div class="brand">
            🏥 <span>Covid-19 Monitoring</span>
        </div>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 <span>Dashboard</span></a>

        <a href="{{ route('covid.index') }}" class="{{ request()->routeIs('covid.*') ? 'active' : '' }}">👥 <span>Data Pasien</span></a>

        <a href="{{ route('vaksinIndex') }}" class="{{ request()->routeIs('vaksinIndex') ? 'active' : '' }}">💉 <span>Informasi Vaksin</span></a>

        <a href="{{ route('hospitals.index') }}" class="{{ request()->routeIs('hospitals.*') ? 'active' : '' }}">🏥 <span>Data Rumah Sakit</span></a>

        <a href="{{ route('testresultIndex') }}" class="{{ request()->routeIs('testresultIndex') ? 'active' : '' }}">🧪 <span>Test Result</span></a>

        <a href="{{ route('reportIndex') }}" class="{{ request()->routeIs('reportIndex') ? 'active' : '' }}">📄 <span>Report</span></a>

        <a href="{{ route('notifikasi') }}" class="{{ request()->routeIs('notifikasi') ? 'active' : '' }}">📢 <span>Notifikasi</span></a>

        <form action="{{ route('logout') }}" method="POST" class="mt-3 px-3">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <!-- CONTENT -->
    <div id="mainContent" class="main-content">
        @yield('content')
    </div>


    <script>
        const toggleBtn = document.getElementById("toggleSidebar");
        const sidebar = document.getElementById("sidebar");
        const content = document.getElementById("mainContent");

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
            content.classList.toggle("collapsed");
            toggleBtn.classList.toggle("collapsed-btn");
        });
    </script>

</body>
</html>
