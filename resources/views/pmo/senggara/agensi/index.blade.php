@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - SENARAI AGENSI')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h5 class="text-xl font-semibold">Senarai Agensi</h5>
        <a href="{{ route('pmo.senggara.agensi.create') }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Tambah Agensi
        </a>
    </div>

    {{-- Pesan Umpan Balik --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kod Agensi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Agensi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kementerian</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($agensiList as $agensi)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 uppercase">
                            {{ $agensi->kod_agensi }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 uppercase">
                            {{ $agensi->nama_agensi }}
                        </td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 uppercase">
                            {{ $agensi->kementerian->nama_kem ?? 'TIADA KEMENTERIAN' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form action="{{ route('pmo.senggara.agensi.toggleStatus', $agensi->IDAgensi) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="font-semibold {{ $agensi->is_active ? 'text-green-600 hover:text-green-900' : 'text-red-600 hover:text-red-900' }}">
                                    {{ $agensi->is_active ? 'AKTIF' : 'TIDAK AKTIF' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium">
                            <a href="{{ route('pmo.senggara.agensi.edit', $agensi->IDAgensi) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Kemaskini</a>
                            <form action="{{ route('pmo.senggara.agensi.destroy', $agensi->IDAgensi) }}" method="POST" class="inline" onsubmit="return confirm('Adakah anda pasti mahu hapus rekod ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tiada agensi ditemui.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
