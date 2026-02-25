<div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="mb-4">PMO Menu</h4>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('pmo.dashboard') }}" class="nav-link text-white">Dashboard</a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('pmo.permohonan.index') }}" class="nav-link text-white">Permohonan</a>
        </li>

        {{-- Contoh submenu --}}
        <li class="nav-item mb-2">
            <a class="nav-link text-white" data-bs-toggle="collapse" href="#laporanSubmenu" role="button" aria-expanded="false" aria-controls="laporanSubmenu">
                Laporan
            </a>
            <div class="collapse ps-3" id="laporanSubmenu">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('pmo.laporan.bulanan') }}" class="nav-link text-white">Bulanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pmo.laporan.tahunan') }}" class="nav-link text-white">Tahunan</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item mt-3">
            <form method="POST" action="{{ route('pmo.logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </li>
    </ul>
</div>
