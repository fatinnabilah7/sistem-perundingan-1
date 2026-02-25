@extends('layouts.sidebar-pmo')

@section('header-title', 'PERTANYAAN / ADUAN - SENARAI')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    
    <div class="flex justify-between items-center mb-4">
        <h5 class="text-xl font-semibold">Senarai Pertanyaan & Aduan</h5>
        <a href="{{ route('pmo.pertanyaan-aduan.create') }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
            Tambah Baharu
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarikh</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tajuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Agensi</th>
                    {{-- FIX: TAMBAH LAJUR MAKLUMBALAS --}}
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Maklumbalas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    {{-- FIX: TAMBAH LAJUR FAQ --}}
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">FAQ</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($pertanyaanList as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{-- FIX: Pastikan lajur 'tarikh' dipaparkan --}}
                            {{ $item->tarikh ? \Carbon\Carbon::parse($item->tarikh)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->jenis }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900">{{ $item->tajuk }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm">
                            {{-- FIX: Guna 'agensiRelasi' untuk nama yang betul --}}
                            {{ $item->agensiRelasi->nama_agensi ?? $item->agensi}}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{-- FIX: Papar status maklumbalas --}}
                            {{ $item->maklumbalas ? 'Telah dijawab' : 'Belum dijawab' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{-- FIX: Semak status == 0 --}}
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $item->status == 0 ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{-- FIX: Papar 'BARU' jika status == 0 --}}
                                {{ $item->status == 0 ? 'BARU' : 'TELAH DIJAWAB' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{-- FIX: Guna accessor 'is_faq' --}}
                            {{ $item->is_faq ? 'Ya' : 'Tidak' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('pmo.pertanyaan-aduan.show', $item) }}" class="text-indigo-600 hover:text-indigo-900">
                                Papar / Balas
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        {{-- FIX: Kemas kini colspan kepada 8 --}}
                        <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tiada rekod pertanyaan atau aduan ditemui.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pertanyaanList->links() }}
    </div>
</div>
@endsection

