@extends('layouts.sidebar-pmo')

@section('header-title', 'DASHBOARD PMO')

@section('content')
{{-- The main background color from the new design is applied here --}}
<div class="space-y-8">

    <div class="text-center text-slate-600 font-semibold tracking-wider py-4">
        SELAMAT DATANG, {{ Auth::user()->name ?? 'PENGGUNA PMO' }}
    </div>



    <div>
        <h2 class="text-lg font-semibold text-slate-700 mb-4">Rekod Permohonan Agensi</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('pmo.permohonan.index', ['status' => 'BARU']) }}" class="block bg-amber-300 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                <div class="text-5xl font-bold text-amber-900">{{ $rekodPermohonan['BARU'] ?? 0 }}</div>
                <div class="mt-2 text-sm uppercase font-semibold text-amber-800">Baru</div>
            </a>
       <a href="{{ route('pmo.permohonan.index', ['status' => ['DALAM SEMAKAN', 'PERBINCANGAN']]) }}" class="block bg-amber-300 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
    
    {{-- 1. Jumlahkan kedua-dua kiraan --}}
    <div class="text-5xl font-bold text-amber-900">{{ ($rekodPermohonan['DALAM SEMAKAN'] ?? 0) + ($rekodPermohonan['PERBINCANGAN'] ?? 0) }}</div>
    
    {{-- 2. Kemaskini label --}}
    <div class="mt-2 text-sm uppercase font-semibold text-amber-800">Dalam Semakan</div>

</a>
            <a href="{{ route('pmo.permohonan.index', ['status' => 'DISOKONG']) }}" class="block bg-slate-50 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                <div class="text-5xl font-bold text-indigo-600">{{ $rekodPermohonan['DISOKONG'] ?? 0 }}</div>
                <div class="mt-2 text-sm uppercase font-semibold text-slate-600">Disokong</div>
            </a>
            <a href="{{ route('pmo.permohonan.index', ['status' => 'TIDAK DISOKONG']) }}" class="block bg-slate-50 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                <div class="text-5xl font-bold text-indigo-600">{{ $rekodPermohonan['TIDAK DISOKONG'] ?? 0 }}</div>
                <div class="mt-2 text-sm uppercase font-semibold text-slate-600">Tidak Disokong</div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <h2 class="text-lg font-semibold text-slate-700 mb-4">Rekod Pertanyaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- FIX: Tambah parameter 'jenis' => 'PERTANYAAN' dan 'status' => 0 --}}
                <a href="{{ route('pmo.pertanyaan-aduan.index', ['jenis' => 'PERTANYAAN', 'status' => 0]) }}" class="block bg-amber-300 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                    <div class="text-5xl font-bold text-amber-900">{{ $rekodPertanyaan['BARU'] ?? 0 }}</div>
                    <div class="mt-2 text-sm uppercase font-semibold text-amber-800">Baru</div>
                </a>
                {{-- FIX: Tambah parameter 'jenis' => 'PERTANYAAN' dan 'status' => 1 --}}
                <a href="{{ route('pmo.pertanyaan-aduan.index', ['jenis' => 'PERTANYAAN', 'status' => 1]) }}" class="block bg-slate-50 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                    <div class="text-5xl font-bold text-teal-600">{{ $rekodPertanyaan['TELAH DIJAWAB'] ?? 0 }}</div>
                    <div class="mt-2 text-sm uppercase font-semibold text-slate-600">Telah Dijawab</div>
                </a>
            </div>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-slate-700 mb-4">Rekod Aduan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- FIX: Tambah parameter 'jenis' => 'ADUAN' dan 'status' => 0 --}}
                <a href="{{ route('pmo.pertanyaan-aduan.index', ['jenis' => 'ADUAN', 'status' => 0]) }}" class="block bg-amber-300 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                    <div class="text-5xl font-bold text-amber-900">{{ $rekodAduan['BARU'] ?? 0 }}</div>
                    <div class="mt-2 text-sm uppercase font-semibold text-amber-800">Baru</div>
                </a>
                {{-- FIX: Tambah parameter 'jenis' => 'ADUAN' dan 'status' => 1 --}}
                <a href="{{ route('pmo.pertanyaan-aduan.index', ['jenis' => 'ADUAN', 'status' => 1]) }}" class="block bg-slate-50 p-6 rounded-lg shadow-md transition-transform hover:scale-105">
                    <div class="text-5xl font-bold text-teal-600">{{ $rekodAduan['TELAH DIJAWAB'] ?? 0 }}</div>
                    <div class="mt-2 text-sm uppercase font-semibold text-slate-600">Telah Dijawab</div>
                </a>
            </div>
        </div>
    </div>
    
    <div>
        <div class="flex items-center mt-4">
           <div class="w-4 h-4 bg-amber-300 rounded-sm mr-3"></div>
           <h2 class="text-base font-semibold text-slate-700">PERLU TINDAKAN PMO</h2>
       </div>
   </div>

    <div class="pt-4">
        <h6 class="text-lg font-semibold mb-3 text-slate-700">Soalan Lazim</h6>
        <div class="space-y-4" x-data="{ open: null }">
            
            {{-- FIX: Tambah `.where('faq', 2)` untuk menapis soalan yang ditanda 'Ya' sahaja --}}
            @forelse($soalanLazim->where('faq', 2) as $faq)
                <div class="bg-white rounded-lg shadow-md">
                    <button @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" class="w-full flex justify-between items-center p-4 text-left">
                        <span class="font-medium text-gray-800">{{ $faq->tajuk }}</span>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open === {{ $faq->id }}}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open === {{ $faq->id }}" x-cloak x-transition class="p-4 border-t text-gray-600">
                        {{ $faq->maklumbalas }}
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-md p-4 text-center text-gray-500">
                    Tiada soalan lazim tersedia pada masa ini.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

