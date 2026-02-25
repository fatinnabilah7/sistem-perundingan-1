@extends('layouts.personel')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Ringkasan Laporan Aktiviti</h1>
        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
            <i class="fas fa-print mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm">Jumlah Projek Terlibat</p>
            <h3 class="text-3xl font-bold text-blue-600">{{ $activitySummary->count() }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm">Total Log Aktiviti</p>
            <h3 class="text-3xl font-bold text-green-600">{{ $activitySummary->sum('total_logs') }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Projek</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Bil. Aktiviti</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Kemaskini Terakhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($activitySummary as $sum)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        {{ $sum->projek->Prj_Nama ?? 'Projek Tidak Diketahui' }}
                    </td>
                    <td class="px-6 py-4 text-center text-sm text-gray-600">
                        {{ $sum->total_logs }}
                    </td>
                    <td class="px-6 py-4 text-right text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($sum->last_update)->format('d/m/Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection