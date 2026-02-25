@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA IMPAK PROJEK')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Mesej Maklum Balas --}}
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold uppercase text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800 uppercase tracking-wider">Senarai Impak Projek</h3>
            <a href="{{ route('pmo.senggara.impak.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-md transition-all active:scale-95">
                Tambah Impak Baru
            </a>
        </div>

        <div class="p-6">
            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-tighter w-20">No.</th>
                            <th class="px-6 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-tighter">Keterangan Impak</th>
                            <th class="px-6 py-3 text-center text-xs font-black text-gray-500 uppercase tracking-tighter w-40">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($listImpak as $index => $impak)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900 uppercase">
                                    {{ $impak->keterangan_impak }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex justify-center items-center space-x-3">
                                        <a href="{{ route('pmo.senggara.impak.edit', $impak->id) }}" class="text-indigo-600 hover:text-indigo-900 font-black uppercase text-[10px] tracking-widest border border-indigo-200 px-2 py-1 rounded hover:bg-indigo-50">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('pmo.senggara.impak.destroy', $impak->id) }}" method="POST" onsubmit="return confirm('Adakah anda pasti mahu memadam rekod impak ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-black uppercase text-[10px] tracking-widest border border-red-200 px-2 py-1 rounded hover:bg-red-50">
                                                Padam
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic uppercase font-bold tracking-widest">Tiada data impak ditemui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection