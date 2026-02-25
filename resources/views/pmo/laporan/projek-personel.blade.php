
@extends('layouts.sidebar-pmo')

{{-- CHANGE: Update the title to be accurate --}}
@section('header-title', 'LAPORAN PERMOHONAN MENGIKUT PERSONEL')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    {{-- CHANGE: Update the heading to be accurate --}}
    <h5 class="text-xl font-semibold mb-4">Laporan Permohonan Mengikut Personel</h5>

    {{-- The form remains the same --}}
     <form action="{{ route('pmo.laporan.projek-personel') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label for="personel_id" class="block text-sm font-medium text-gray-700">Personel</label>
                <select name="personel_id" id="personel_id" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">-- PILIH PERSONEL --</option>
                    @foreach($personelList as $personel)
                        <option value="{{ $personel->IDPersonel }}" {{ (isset($input['personel_id']) && $input['personel_id'] == $personel->IDPersonel) ? 'selected' : '' }}>
                            {{ strtoupper($personel->NamaPer) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Jana Laporan
                </button>
                <a href="{{ route('pmo.laporan.projek-personel') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Set Semula
                </a>
            </div>
        </div>
    </form>

    @if($selectedPersonel)
    <div class="mt-8">
        <div class="text-center mb-4">
            <h6 class="font-semibold">LAPORAN BAGI PERSONEL: {{ strtoupper($selectedPersonel->NamaPer) }}</h6>
        </div>
        
<div class="overflow-x-auto">
    <table id="reportTable" class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bil</th>
                {{-- TAMBAH: Header Nama Projek --}}
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Projek</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk Permohonan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($permohonanList as $index => $permohonan)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                
                {{-- TAMBAH: Paparan Nama Projek daripada Hubungan --}}
                <td class="px-6 py-4 whitespace-normal text-sm font-medium text-indigo-600 uppercase">
                    {{ $permohonan->projek->Prj_Nama ?? 'TIADA PROJEK' }}
                </td>

                <td class="px-6 py-4 whitespace-normal text-sm text-gray-900 uppercase">
                    {{ $permohonan->tajuk }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $permohonan->status == 'LULUS' ? 'text-green-600' : 'text-gray-600' }}">
                    {{ $permohonan->status }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Tiada permohonan ditemui untuk personel ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
    {{-- Your DataTables scripts remain the same --}}
@endpush