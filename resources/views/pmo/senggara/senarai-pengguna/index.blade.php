@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - SENARAI PENGGUNA')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h5 class="text-xl font-semibold">Senarai Pengguna Berdaftar</h5>
        {{-- Optional: Add a link to the registration page if needed --}}
        <a href="{{ route('pmo.senggara.pendaftaran-pengguna.create') }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
            Daftar Pengguna Baru
        </a>
    </div>

    {{-- Feedback Messages --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Penuh</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">E-mel</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jawatan</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agensi</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">JPICT</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($senaraiPengguna as $pengguna)
                    <tr>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900 uppercase">{{ $pengguna->nama_penuh }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $pengguna->email }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 uppercase">{{ $pengguna->jawatan }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 uppercase">{{ $pengguna->agensi }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium">
                            {{ $pengguna->isJPICT ? 'YA' : 'TIDAK' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            <form action="{{ route('pmo.senggara.senarai-pengguna.toggleStatus', $pengguna) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pengguna->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $pengguna->is_active ? 'AKTIF' : 'TIDAK AKTIF' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium">
                            <a href="{{ route('pmo.senggara.pendaftaran-pengguna.edit', $pengguna->id) }}" class="text-indigo-600 hover:text-indigo-900">Kemaskini</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tiada pengguna berdaftar ditemui.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

