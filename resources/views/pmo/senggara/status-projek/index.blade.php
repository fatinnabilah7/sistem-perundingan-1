@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA STATUS PROJEK')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Mesej Berjaya --}}
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold uppercase text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800 uppercase tracking-wider">Senarai Status Projek</h3>
            <a href="{{ route('pmo.senggara.status-projek.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-md transition-all">
                Tambah Status Baru
            </a>
        </div>

        <div class="p-6">
            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-black text-gray-500 uppercase">No.</th>
                            <th class="px-6 py-3 text-left text-xs font-black text-gray-500 uppercase">Nama Status</th>
                            <th class="px-6 py-3 text-center text-xs font-black text-gray-500 uppercase w-32">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($statuses as $index => $status)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 uppercase">
                                    {{ $status->nama_status }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                                    <a href="{{ route('pmo.senggara.status-projek.edit', $status->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold uppercase text-xs">Edit</a>
                                    
                                    <form action="{{ route('pmo.senggara.status-projek.destroy', $status->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Adakah anda pasti mahu memadam status ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold uppercase text-xs">Padam</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic uppercase font-semibold">Tiada data ditemui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection