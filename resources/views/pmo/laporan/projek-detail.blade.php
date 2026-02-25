@extends('layouts.sidebar-pmo')

@section('header-title', 'MAKLUMAT TERPERINCI PROJEK')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold border-b pb-2 mb-4">{{ $projek->Prj_Nama }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
          <div><strong>Kementerian:</strong> {{ $projek->permohonan->first()->kementerian ?? 'N/A' }}</div>
<div><strong>Agensi:</strong> {{ $projek->permohonan->first()->agensi ?? 'N/A' }}</div>
            <div><strong>Tarikh Daftar:</strong> {{ $projek->Prj_TkhDaftar }}</div>
            <div><strong>Status:</strong> {{ $projek->Prj_Status }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-md font-bold mb-4">Sejarah Aktiviti & Kemaskini</h3>
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Tarikh</th>
                    <th class="px-4 py-2 text-left">Deskripsi Aktiviti</th>
                    <th class="px-4 py-2 text-left">Personel</th>
                </tr>
            </thead>
            <tbody>
               @forelse($projek->aktivitiLogs as $log)
<tr class="border-b">
    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($log->tarikh_kemaskini)->format('d/m/Y') }}</td>
    <td class="px-4 py-2">{{ $log->deskripsi_aktiviti }}</td>
    <td class="px-4 py-2">
        {{-- Access the personnel name via the relationship in your SppProjekAktiviti model --}}
        {{ $log->personnel->NamaPer ?? 'N/A' }}
    </td>
</tr>
@empty
<tr>
    <td colspan="3" class="px-4 py-2 text-center text-gray-400">Tiada sejarah aktiviti ditemui.</td>
</tr>
@endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection