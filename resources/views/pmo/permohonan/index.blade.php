@extends('layouts.sidebar-pmo')

@section('header-title', 'PERMOHONAN - SENARAI PERMOHONAN')

@section('content')

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h5 class="text-xl font-semibold">Senarai Permohonan</h5>
    </div>

    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agensi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pegawai</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($permohonan as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->tarikh_mohon ? $item->tarikh_mohon->format('d-m-Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-semibold text-indigo-700 uppercase">
                            {{-- This displays the agency code or name stored in the permohonan table --}}
                            {{ $item->agensi ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900 uppercase">
                            {{ $item->tajuk }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $current_status = $item->latestStatus?->status ?? $item->status;
                                $status_display = strtoupper($current_status);
                                $badge_class = 'text-gray-800 bg-gray-100'; // Default
        
                                if (in_array($status_display, ['BARU'])) {
                                    $badge_class = 'text-blue-800 bg-blue-100';
                                } elseif (in_array($status_display, ['DALAM SEMAKAN', 'PERBINCANGAN'])) {
                                    $status_display = 'DALAM SEMAKAN';
                                    $badge_class = 'text-yellow-800 bg-yellow-100';
                                } elseif (in_array($status_display, ['BERJAYA', 'DISOKONG'])) {
                                    $status_display = 'DISOKONG';
                                    $badge_class = 'text-green-800 bg-green-100';
                                } elseif ($status_display == 'TIDAK DISOKONG') {
                                    $badge_class = 'text-red-800 bg-red-100';
                                }
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badge_class }}">
                                {{ $status_display }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            <a href="{{ route('pmo.permohonan.show', $item->id) }}" 
                               class="text-blue-600 hover:text-blue-900 inline-block p-1 hover:bg-blue-50 rounded" 
                               title="Lihat Butiran">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                            Tiada permohonan ditemui dalam rekod.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($permohonan, 'links'))
        <div class="mt-4">
            {{ $permohonan->links() }}
        </div>
    @endif
</div>
@endsection