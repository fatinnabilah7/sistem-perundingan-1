<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPP Personel - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex">

    <aside class="w-64 bg-[#111827] min-h-screen text-white flex flex-col shadow-xl fixed">
        <div class="p-6 border-b border-gray-800 text-center">
            <h1 class="text-2xl font-bold text-blue-500">SPP <span class="text-white text-sm opacity-50">Personel</span></h1>
        </div>

<nav class="flex-grow p-4 space-y-2">
    <a href="{{ route('personel.dashboard') }}" 
       class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('personel.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
        <i class="fas fa-home w-6 text-center"></i>
        <span class="ml-3 font-medium">Dashboard</span>
    </a>

    <a href="{{ route('personel.laporan.index') }}" 
       class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('personel.laporan.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
        <i class="fas fa-chart-line w-6 text-center"></i>
        <span class="ml-3 font-medium">Laporan Aktiviti</span>
    </a>
</nav>

            



        <div class="p-4 border-t border-gray-800">
            <div class="flex items-center p-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
                    {{ substr(Auth::guard('personel')->user()->NamaPer, 0, 1) }}
                </div>
                <div class="ml-3 overflow-hidden">
                    <p class="text-sm font-bold truncate">{{ Auth::guard('personel')->user()->NamaPer }}</p>
                    <p class="text-xs text-gray-500 uppercase tracking-tighter">{{ Auth::guard('personel')->user()->GredPer }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('personel.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center p-3 text-red-400 hover:bg-red-900/20 rounded-lg transition">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span class="ml-3 font-medium">Log Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-grow ml-64 min-h-screen">
        <header class="bg-white border-b p-4 flex justify-between items-center sticky top-0 z-10">
            <div class="text-gray-500 text-sm">
                Sistem Perkhidmatan Perundingan > @yield('title', 'Dashboard')
            </div>
            <div class="text-sm font-medium text-gray-700">
                Tarikh: {{ date('d/m/Y') }}
            </div>
        </header>

        <div class="p-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>