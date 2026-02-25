{{-- FILE: resources/views/laporan/index.blade.php --}}
@extends('layouts.app')

@section('header-title', 'LAPORAN PERMOHOHAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">Laporan Permohonan Mengikut Status</h3>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('agency.laporan.index') }}" class="mb-6 bg-gray-50 p-4 rounded-md border">
        <div class="space-y-4">
            {{-- Date Filters Group --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Pilih Tarikh</label>
                <div class="flex items-center space-x-2 mt-1">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="block w-full md:w-auto border-gray-300 rounded-md shadow-sm text-sm" placeholder="dd/mm/yyyy">
                    <span>hingga</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="block w-full md:w-auto border-gray-300 rounded-md shadow-sm text-sm" placeholder="dd/mm/yyyy">
                </div>
            </div>

            {{-- Status Filter Group --}}
            <div>
                <label for="Status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="Status" name="Status" class="mt-1 block w-full md:w-1/3 border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="SEMUA" @if(request('Status') == 'SEMUA') selected @endif>SEMUA</option>
                    <option value="BARU" @if(request('Status') == 'BARU') selected @endif>BARU</option>
                    <option value="DALAM SEMAKAN" @if(request('Status') == 'DALAM SEMAKAN') selected @endif>DALAM SEMAKAN</option>
                    <option value="DISOKONG" @if(request('Status') == 'DISOKONG') selected @endif>DISOKONG</option>
                    <option value="TIDAK DISOKONG" @if(request('Status') == 'TIDAK DISOKONG') selected @endif>TIDAK DISOKONG</option>
                </select>
            </div>

            {{-- Buttons Group --}}
            <div class="flex space-x-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">Hantar</button>
                <a href="{{ route('agency.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Set Semula</a>
            </div>
        </div>
    </form>

    {{-- Results Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh Mohon</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk Permohonan</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pegawai Agensi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bahagian</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($permohonan as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($item->tarikh_mohon)->format('d-m-Y') }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900">{{ $item->tajuk }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->bahagian }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tiada rekod dijumpai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
