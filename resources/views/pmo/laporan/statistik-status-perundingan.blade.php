@extends('layouts.sidebar-pmo')

@section('header-title', 'LAPORAN - STATISTIK STATUS PERUNDINGAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    
    {{-- Header dan Filter --}}
    <div class="mb-6">
        <h5 class="text-xl font-semibold">Statistik Status Permohonan Perkhidmatan Perundingan</h5>
        <p class="text-gray-600 mt-1">Pilih julat tarikh untuk menjana statistik. Jika tiada tarikh dipilih, semua rekod akan dipaparkan.</p>

        <form method="POST" action="{{ route('pmo.laporan.statistik-status-perundingan') }}" class="mt-4 p-4 bg-gray-50 rounded-lg border">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Tarikh Mula:</label>
                    <input type="date" id="start_date" name="start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="{{ $input['start_date'] ?? '' }}">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700">Tarikh Akhir:</label>
                    <input type="date" id="end_date" name="end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="{{ $input['end_date'] ?? '' }}">
                </div>
                <div class="flex space-x-2">
                     <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Hantar
                    </button>
                    <a href="{{ route('pmo.laporan.statistik-status-perundingan') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Set Semula
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Tampilan Bagan --}}
    <div class="mt-8">
        @if($isPostRequest || count($statusLabels) > 0 || count($kategoriLabels) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Bagan Status --}}
                <div class="p-4 border rounded-lg bg-white">
                    @if(count($statusLabels) > 0)
                        <canvas id="statusChart"></canvas>
                    @else
                        <div class="text-center py-10">
                            <h6 class="font-semibold">Status Permohonan Perkhidmatan Perundingan</h6>
                            <p class="text-gray-500 mt-2">Tiada data dijumpai.</p>
                        </div>
                    @endif
                </div>

                {{-- Bagan Kategori --}}
                <div class="p-4 border rounded-lg bg-white">
                     @if(count($kategoriLabels) > 0)
                        <canvas id="kategoriChart"></canvas>
                    @else
                        <div class="text-center py-10">
                            <h6 class="font-semibold">Permohonan Mengikut Kategori</h6>
                            <p class="text-gray-500 mt-2">Tiada data dijumpai.</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
             <div class="text-center py-10 px-4 border-2 border-dashed border-gray-300 rounded-lg">
                <p class="text-gray-500">Sila pilih julat tarikh dan tekan 'HANTAR' untuk menjana statistik.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Data untuk Bagan Status
        const statusLabels = @json($statusLabels);
        const statusData = @json($statusData);
        if (statusLabels.length > 0) {
            const ctx1 = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx1, {
                type: 'pie',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#34D399', '#F87171', '#FBBF24', '#60A5FA'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        title: {
                            display: true,
                            text: 'Status Permohonan Perkhidmatan Perundingan',
                            font: { size: 16 }
                        }
                    }
                }
            });
        }

        // Data untuk Bagan Kategori
        const kategoriLabels = @json($kategoriLabels);
        const kategoriData = @json($kategoriData);
        if (kategoriLabels.length > 0) {
            const ctx2 = document.getElementById('kategoriChart').getContext('2d');
            new Chart(ctx2, {
                type: 'pie',
                data: {
                    labels: kategoriLabels,
                    datasets: [{
                        data: kategoriData,
                        backgroundColor: ['#A78BFA', '#F472B6', '#FBBF24', '#34D399', '#60A5FA'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        title: {
                            display: true,
                            text: 'Permohonan Mengikut Kategori (Tahun Ini)',
                            font: { size: 16 }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
