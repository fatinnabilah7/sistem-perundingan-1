@extends('layouts.sidebar-pmo')

@section('header-title', 'LAPORAN - STATISTIK PERMOHONAN')

@push('styles')
    {{-- CanvasJS akan dimuat di dalam skrip di bawah --}}
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Statistik Permohonan</h5>

    {{-- Formulir Filter --}}
    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
        <form id="filterForm" method="POST" action="{{ route('pmo.laporan.statistik-permohonan') }}">
            @csrf
            <h6 class="text-base font-semibold text-gray-700 mb-2">Pilih Julat Tarikh:</h6>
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
                    <button type="submit" name="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Jana Laporan
                    </button>
                    <a href="{{ route('pmo.laporan.statistik-permohonan') }}" class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Set Semula
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Penampung Bagan --}}
    @if($isPostRequest)
        @if (empty($dataPointsStatus) && empty($dataPointsAgensi))
            <div class="text-center py-12">
                <p class="text-gray-500">Tiada data dijumpai untuk julat tarikh yang dipilih.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                <div>
                    <div id="chartContainerStatus" style="height: 400px; width: 100%;"></div>
                </div>
                <div>
                    <div id="chartContainerAgensi" style="height: 400px; width: 100%;"></div>
                </div>
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <p class="text-gray-500">Sila pilih julat tarikh dan tekan 'Jana Laporan' untuk memaparkan statistik.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
window.onload = function() {
    const isPostRequest = @json($isPostRequest);

    // --- Logika untuk Bagan Status (Bagan Pai) ---
    const dataPointsStatus = @json($dataPointsStatus);
    if (isPostRequest && dataPointsStatus.length > 0) {
        var chartStatus = new CanvasJS.Chart("chartContainerStatus", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light2",
            title: {
                text: "Statistik Mengikut Status Projek"
            },
            data: [{
                type: "pie",
                indexLabel: "{label}: {y} (#percent%)",
                showInLegend: true,
                legendText: "{label}",
                dataPoints: dataPointsStatus
            }]
        });
        chartStatus.render();
    } else if (isPostRequest) {
         document.getElementById("chartContainerStatus").innerHTML = "<div class='text-center p-10 text-gray-500'>Tiada data status untuk dipaparkan.</div>";
    }

    // --- Logika untuk Bagan Agensi (Bagan Bar) ---
    const dataPointsAgensi = @json($dataPointsAgensi);
    if (isPostRequest && dataPointsAgensi.length > 0) {
        var chartAgensi = new CanvasJS.Chart("chartContainerAgensi", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light2",
            title: {
                text: "Statistik Permohonan Mengikut Agensi"
            },
            axisY: {
                title: "Jumlah Permohonan",
                includeZero: true
            },
            axisX: {
                title: "Agensi / Kementerian",
                labelAngle: -30,
                labelFontSize: 10,
                interval: 1
            },
            data: [{
                type: "bar",
                indexLabel: "{y}",
                indexLabelFontColor: "#5A5757",
                indexLabelPlacement: "outside",
                dataPoints: dataPointsAgensi
            }]
        });
        chartAgensi.render();
    } else if (isPostRequest) {
        document.getElementById("chartContainerAgensi").innerHTML = "<div class='text-center p-10 text-gray-500'>Tiada data agensi untuk dipaparkan.</div>";
    }
};
</script>
@endpush
