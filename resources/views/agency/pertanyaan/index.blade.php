{{-- FILE: resources/views/pertanyaan/index.blade.php --}}
@extends('layouts.sidebar-agensi')

@section('header-title', 'SENARAI PERTANYAAN / ADUAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-4 space-y-1 grid grid-cols-[auto,1fr] items-baseline gap-x-2">
        <strong class="text-right">KEMENTERIAN</strong>
        <p class="uppercase">: {{ Auth::guard('agensi')->user()->kementerian }}</p>
        <strong class="text-right">AGENSI</strong>
        <p class="uppercase">: {{ Auth::guard('agensi')->user()->agensi }}</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Maklumbalas</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($pertanyaan as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($item->tarikh)->format('d-m-Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 uppercase">
                            {{ $item->jenis }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900 uppercase">
                            {{ $item->tajuk }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 uppercase">
                            {{ $item->maklumbalas ?? 'DALAM TINDAKAN' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            <a href="{{ route('agency.pertanyaan.show', $item->id) }}" class="text-blue-600 hover:text-blue-900">
                                <svg class="h-5 w-5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tiada pertanyaan atau aduan ditemui.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
            Kembali
        </a>
    </div>
</div>
@endsection
