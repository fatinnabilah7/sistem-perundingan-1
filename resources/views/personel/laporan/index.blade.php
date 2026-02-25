@extends('layouts.personel')

@section('title', 'Laporan Aktiviti')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Ringkasan Laporan Aktiviti</h1>
        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition no-print">
            <i class="fas fa-print mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg text-blue-600 mr-4">
                    <i class="fas fa-tasks fa-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Projek Aktif</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $activitySummary->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg text-green-600 mr-4">
                    <i class="fas fa-history fa-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Jumlah Log Aktiviti</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $activitySummary->sum('total_logs') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Projek</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Bilangan Log</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Kemaskini Terakhir</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($activitySummary as $sum)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-gray-900">
                            {{ $sum->projek->Prj_Nama ?? 'Projek ID: ' . $sum->id_projek }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $sum->projek->NamaAgensi ?? 'Tiada Maklumat Agensi' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $sum->total_logs }} Log
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm text-gray-500">
                        {{ $sum->last_update ? \Carbon\Carbon::parse($sum->last_update)->format('d/m/Y') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">
                        Tiada rekod aktiviti dijumpai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        .no-print, aside, header { display: none !important; }
        main { margin-left: 0 !important; width: 100% !important; }
        .container { max-width: none !important; width: 100% !important; }
        body { background: white !important; }
    }
</style>
@endsection