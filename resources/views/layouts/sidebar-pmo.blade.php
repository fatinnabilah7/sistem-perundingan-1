<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- fileUploadHandler must exist before Alpine initializes -->
    <script>
    window.fileUploadHandler = function () {
        return {
            files: [],
            fileChosenText: 'No file chosen',

            handleFileSelect(event) {
                const selectedFiles = Array.from(event.target.files || []);
                const maxFileSize = 10 * 1024 * 1024; // 10MB
                const allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];

                selectedFiles.forEach(file => {
                    if (file.size > maxFileSize) {
                        alert(`Fail "${file.name}" melebihi saiz maksimum 10MB.`);
                        return;
                    }
                    if (!allowedMimes.includes(file.type)) {
                        alert(`Jenis fail "${file.name}" tidak dibenarkan.`);
                        return;
                    }
                    // avoid exact duplicate (same name + size)
                    if (!this.files.some(f => f.name === file.name && f.size === file.size)) {
                        this.files.push(file);
                    }
                });

                this.updateFileInput();
            },

            removeFile(index) {
                this.files.splice(index, 1);
                this.updateFileInput();
            },

            updateFileInput() {
                const dataTransfer = new DataTransfer();
                this.files.forEach(file => dataTransfer.items.add(file));

                // Prefer $refs when available (Alpine), fallback to DOM id
                if (this.$refs && this.$refs.fileInput) {
                    this.$refs.fileInput.files = dataTransfer.files;
                } else {
                    const input = document.getElementById('files');
                    if (input) input.files = dataTransfer.files;
                }

                this.fileChosenText = this.files.length > 0 
                    ? this.files.map(f => f.name).join(', ') 
                    : 'No file chosen';
            }
        }
    }
    </script>

    <!-- Alpine JS (deferred) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="font-sans antialiased">
    <div x-data="{ sidebarOpen: true }" class="flex min-h-screen bg-gray-200">
        <!-- Sidebar -->
        <aside x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-30 w-64 bg-[#111827] text-white flex flex-col">
            <div class="flex items-center justify-center h-16 bg-gray-900 px-4">
                <img src="{{ asset('images/auth_character.png') }}" alt="Logo" class="h-8 w-auto mr-3 flex-shrink-0">
                <div class="font-semibold text-sm text-center leading-tight">
                    SISTEM PERKHIDMATAN<br>PERUNDINGAN
                </div>
            </div>
            <nav class="flex-1 px-2 py-4 space-y-1">
                <!-- DASHBOARD -->
                <a href="{{ route('pmo.dashboard') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 {{ request()->routeIs('pmo.dashboard') ? 'bg-gray-700' : '' }}">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    DASHBOARD
                </a>
                
                <!-- PERMOHONAN -->
                <div x-data="{ open: {{ request()->routeIs('pmo.permohonan.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none">
                        <span class="flex items-center">
                           <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            PERMOHONAN
                        </span>
                        <svg class="h-5 w-5 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-8 mt-1 space-y-1">
                        <a href="{{ route('pmo.permohonan.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700 {{ request()->routeIs('pmo.permohonan.index') ? 'bg-gray-600' : '' }}">Senarai Permohonan</a>
                        <a href="{{ route('pmo.permohonan.create') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700 {{ request()->routeIs('pmo.permohonan.create') ? 'bg-gray-600' : '' }}">Permohonan</a>
                    </div>
                </div>

                <!-- SENGGARA REKOD -->
                <div x-data="{ open: {{ request()->routeIs('pmo.senggara.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none">
                        <span class="flex items-center">
                           <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            SENGGARA REKOD
                        </span>
                        <svg class="h-5 w-5 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-8 mt-1 space-y-1">
                        <a href="{{ route('pmo.senggara.projek.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.projek.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai Projek</a>
                        <a href="{{ route('pmo.senggara.kategori-permohonan.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.kategori-permohonan.*') ? 'bg-gray-600' : '' }}">Kemaskini Kategori Permohonan</a>
                        <a href="{{ route('pmo.senggara.kaedah-pelaksanaan.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.kaedah-pelaksanaan.*') ? 'bg-gray-600' : '' }}">Kemaskini Kaedah Pelaksanaan</a>
                        <a href="{{ route('pmo.senggara.status-projek.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.status-projek.*') ? 'bg-gray-600' : '' }}">Kemaskini Status Projek</a>
                        <a href="{{ route('pmo.senggara.impak.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.impak.*') ? 'bg-gray-600' : '' }}">Kemaskini Impak</a>
                        <a href="{{ route('pmo.senggara.kategori-perkhidmatan.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.kategori-perkhidmatan.*') ? 'bg-gray-600' : '' }}">Kemaskini Kategori Perkhidmatan</a>
                        <a href="{{ route('pmo.senggara.pendaftaran-pengguna.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.pendaftaran-pengguna.*') ? 'bg-gray-600' : '' }}">Pendaftaran Pengguna</a>
                        <a href="{{ route('pmo.senggara.pendaftaran-pmo.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.pendaftaran-pmo.*') ? 'bg-gray-600' : '' }}">Pendaftaran PMO</a>
                        <a href="{{ route('pmo.senggara.senarai-pengguna.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.senarai-pengguna.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai Pengguna</a>
                        <a href="{{ route('pmo.senggara.senarai-pmo.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.senarai-pmo.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai PMO</a>
                        <a href="{{ route('pmo.senggara.personel.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.personel.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai Personel JDN</a>
                        <a href="{{ route('pmo.senggara.kementerian.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.kementerian.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai Kementerian</a>
                        <a href="{{ route('pmo.senggara.agensi.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.agensi.*') ? 'bg-gray-600' : '' }}">Kemaskini Senarai Agensi</a>
                        <a href="{{ route('pmo.senggara.templat-surat.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.senggara.templat-surat.*') ? 'bg-gray-600' : '' }}">Templat Surat</a>
                    </div>
                </div>

                <!-- LAPORAN -->
<a href="{{ route('pmo.laporan.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 {{ request()->routeIs('pmo.laporan.index') ? 'bg-gray-700' : '' }}">
    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    LAPORAN
</a>

                <!-- PERTANYAAN / ADUAN -->
                <div x-data="{ open: {{ request()->routeIs('pmo.pertanyaan-aduan.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none">
                        <span class="flex items-center">
                           <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            PERTANYAAN / ADUAN
                        </span>
                        <svg class="h-5 w-5 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-8 mt-1 space-y-1">
                        <a href="{{ route('pmo.pertanyaan-aduan.index') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.pertanyaan-aduan.index') ? 'bg-gray-600' : '' }}">Senarai Pertanyaan/Aduan</a>
                        <a href="{{ route('pmo.pertanyaan-aduan.create') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.pertanyaanaduan.create') ? 'bg-gray-600' : '' }}">Pertanyaan/Aduan Baharu</a>
                    </div>
                </div>

                <!-- PENGGUNA -->
                <div x-data="{ open: {{ request()->routeIs('pmo.pengguna.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none">
                        <span class="flex items-center">
                           <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            PENGGUNA
                        </span>
                        <svg class="h-5 w-5 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-8 mt-1 space-y-1">
                        <a href="{{ route('pmo.pengguna.profil') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.pengguna.profil') ? 'bg-gray-600' : '' }}">Kemaskini Profil</a>
                        <a href="{{ route('pmo.pengguna.kata-laluan.update') }}" class="block px-4 py-2 text-xs rounded-md hover:bg-gray-700{{ request()->routeIs('pmo.pengguna.inde.kata-laluan.update') ? 'bg-gray-600' : '' }}">Kemaskini Kata Laluan</a>
                    </div>
                </div>
            </nav>
            <div class="px-2 py-4">
                <form method="POST" action="{{ route('pmo.logout') }}">
                    @csrf
                    <a href="{{ route('pmo.logout') }}" 
                       onclick="event.preventDefault(); this.closest('form').submit();" 
                       class="flex items-center px-4 py-2 text-sm font-medium rounded-md bg-red-600 hover:bg-red-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        LOG KELUAR
                    </a>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden" :class="{'lg:ml-64': sidebarOpen}">
            <!-- Header -->
            <header class="flex justify-between items-center p-4 bg-white border-b">
                <div class="flex items-center">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold ml-4">@yield('header-title', 'DASHBOARD')</h1>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-200">
                <div class="container mx-auto px-6 py-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    

    @stack('scripts')
</body>
<script>
window.addEventListener('pageshow', function(event) {
    if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
        // Force reload from server
        window.location.reload(true);
    }
});
</script>
</html>

