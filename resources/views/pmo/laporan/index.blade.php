@extends('layouts.sidebar-pmo') 

@section('header-title', 'SENARAI LAPORAN')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @php
        $reports = [
            ['route' => 'pmo.laporan.permohonan-status', 'label' => 'a. Laporan Permohonan Mengikut Status'],
            ['route' => 'pmo.laporan.permohonan-agensi', 'label' => 'b. Laporan Permohonan Mengikut Agensi'],
            ['route' => 'pmo.laporan.projek-personel', 'label' => 'c. Laporan Projek Personel'],
            ['route' => 'pmo.log.index', 'label' => 'd. Laporan Log Capaian'],
            ['route' => 'pmo.laporan.statistik-permohonan', 'label' => 'e. Statistik Permohonan'],
            ['route' => 'pmo.laporan.statistik-kementerian', 'label' => 'f. Statistik Permohonan Mengikut Kementerian'],
            ['route' => 'pmo.laporan.statistik-skop', 'label' => 'g. Statistik Permohonan Mengikut Skop Perkhidmatan'],
            ['route' => 'pmo.laporan.statistik-kategori', 'label' => 'h. Statistik Permohonan Mengikut Kategori Perkhidmatan'],
            ['route' => 'pmo.laporan.statistik-kepakaran', 'label' => 'i. Statistik Permohonan Mengikut Bidang Kepakaran'],
            ['route' => 'pmo.laporan.statistik-status-perundingan', 'label' => 'j. Statistik Status Permohonan Perkhidmatan Perundingan'],
            ['route' => 'pmo.laporan.statistik-rundingan-nasihat', 'label' => 'k. Statistik Permohonan Rundingan & Khidmat Nasihat'],
            ['route' => 'pmo.laporan.aktiviti-projek', 'label' => 'l. Laporan Aktiviti Projek'],
            ['route' => 'pmo.laporan.projek-personel-aktiviti', 'label' => 'm. Senarai Projek & Aktiviti Terkini'],
        ];
    @endphp

    @foreach($reports as $report)
    <a href="{{ route($report['route']) }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition duration-200 border-l-4 border-l-blue-500">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-semibold text-gray-900 leading-tight">
                    {{ $report['label'] }}
                </p>
            </div>
        </div>
    </a>
    @endforeach
</div>
@endsection