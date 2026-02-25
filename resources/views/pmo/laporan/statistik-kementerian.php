@extends('layouts.sidebar-pmo')

@section('header-title', 'LAPORAN - STATISTIK PERMOHONAN MENGIKUT KEMENTERIAN')

@push('styles')
    {{-- Tidak ada gaya khusus yang diperlukan untuk halaman ini --}}
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    
    {{-- Header dan Filter --}}
    <div class="mb-6">
        <h5 class="text-xl font-semibold">Statistik Permohonan Mengikut Kementerian</h5>
        <p class="text-gray-600 mt-1">Pilih julat tarikh untuk menjana statistik. Jika tiada tarikh dipilih, semua rekod akan dipaparkan.</p>

        <form method="POST" action="{{ route('pmo.laporan.statistik-kementerian') }}" class="mt-4 p-4 bg-gray-50 rounded-lg border">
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
                    <a href="{{ route('pmo.laporan.statistik-kementerian') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Set Semula
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Tampilan Bagan --}}
    <div class="mt-8">
        @if($isPostRequest || count($labels) > 0)
            @if(count($labels) > 0)
                <div class="p-4 border rounded-lg bg-white">
                    <canvas id="kementerianChart"></canvas>
                </div>
            @else
                <div class="text-center py-10 px-4 border-2 border-dashed border-gray-300 rounded-lg">
                    <p class="text-gray-500">Tiada data dijumpai untuk julat tarikh yang dipilih.</p>
                </div>
            @endif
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
        const labels = @json($labels);
        const data = @json($data);
        const isPostRequest = @json($isPostRequest);

        if ((isPostRequest && labels.length > 0) || (!isPostRequest && labels.length > 0)) {
            const ctx = document.getElementById('kementerianChart').getContext('2d');
            const kementerianChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Bilangan Permohonan',
                        data: data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)', 'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)',
                            'rgba(199, 199, 199, 0.7)', 'rgba(255, 99, 71, 0.7)',
                            'rgba(60, 179, 113, 0.7)', 'rgba(100, 149, 237, 0.7)',
                            'rgba(210, 105, 30, 0.7)', 'rgba(106, 90, 205, 0.7)',
                            'rgba(0, 206, 209, 0.7)', 'rgba(220, 20, 60, 0.7)',
                            'rgba(0, 128, 128, 0.7)', 'rgba(255, 140, 0, 0.7)',
                        ],
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Bilangan Permohonan Mengikut Kementerian',
                            font: {
                                size: 18
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
