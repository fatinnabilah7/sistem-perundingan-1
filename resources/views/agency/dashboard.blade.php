{{-- FILE: resources/views/agency/dashboard.blade.php --}}
@extends('layouts.sidebar-agensi')

@section('header-title', 'DASHBOARD')

@section('content')
    {{-- Success Message for Permohonan form --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Berjaya!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-700">SELAMAT DATANG, {{ Auth::guard('agensi')->user()->nama_penuh ?? 'Pengguna' }}</h2>
    </div>

    <div>
        <h3 class="text-lg font-medium text-gray-700 mb-4">Rekod Permohonan Agensi</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card: Baru -->
            <a href="{{ route('agency.permohonan.baru') }}" class="bg-white rounded-lg shadow-md p-6 block hover:bg-gray-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase">BARU</p>
                        <p class="text-3xl font-bold text-blue-500">{{ $counts['baru'] }}</p>
                    </div>
                </div>
            </a>
            <!-- Card: Dalam Semakan -->
            <a href="{{ route('agency.permohonan.semakan') }}" class="bg-white rounded-lg shadow-md p-6 block hover:bg-gray-50 transition">
                 <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase">DALAM SEMAKAN</p>
                        <p class="text-3xl font-bold text-yellow-500">{{ $counts['semakan'] }}</p>
                    </div>
                </div>
            </a>
            <!-- Card: Disokong -->
            <a href="{{ route('agency.permohonan.disokong') }}" class="bg-white rounded-lg shadow-md p-6 block hover:bg-gray-50 transition">
                 <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase">DISOKONG</p>
                        <p class="text-3xl font-bold text-green-500">{{ $counts['disokong'] }}</p>
                    </div>
                </div>
            </a>
            <!-- Card: Tidak Disokong -->
            <a href="{{ route('agency.permohonan.tidakDisokong') }}" class="bg-white rounded-lg shadow-md p-6 block hover:bg-gray-50 transition">
                 <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase">TIDAK DISOKONG</p>
                        <p class="text-3xl font-bold text-red-500">{{ $counts['tidak_disokong'] }}</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-4">Soalan Lazim</h3>
        <div x-data="{ open: null }" class="space-y-2">
            @forelse ($faq as $faq_item)
                <div class="border rounded-md">
                    <button @click="open = open === {{ $faq_item->id }} ? null : {{ $faq_item->id }}" class="w-full flex justify-between items-center p-4 focus:outline-none">
                        <span class="text-left font-medium text-gray-800">{{ $faq_item->tajuk }}</span>
                        <svg class="h-5 w-5 transform transition-transform" :class="{ 'rotate-180': open === {{ $faq_item->id }} }" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open === {{ $faq_item->id }}" x-cloak x-transition class="p-4 pt-0 text-gray-600">
                        {!! nl2br(e($faq_item->maklumbalas)) !!}
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Tiada soalan lazim ditemui.</p>
            @endforelse
        </div>
    </div>
@endsection
