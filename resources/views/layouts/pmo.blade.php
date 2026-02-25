<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PMO - Sistem Perkhidmatan Perundingan</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
            <h4 class="mb-4">📌 Menu PMO</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.dashboard') }}">📊 Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.permohonan') }}">📝 Senarai Permohonan</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.laporan') }}">📑 Laporan</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.kementerian') }}">🏛️ Kementerian</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.agensi') }}">🏢 Agensi</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('pmo.pengguna') }}">👤 Pengguna</a></li>
            </ul>
        </nav>

        <!-- Content -->
        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
