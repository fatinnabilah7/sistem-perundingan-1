@extends('layouts.sidebar-pmo')

@section('header-title', 'LAPORAN - AKTIVITI PROJEK')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    
    {{-- Header dan Filter --}}
    <div class="mb-6">
        <h5 class="text-xl font-semibold">Laporan Aktiviti Projek</h5>
        <p class="text-gray-600 mt-1">Gunakan filter di bawah untuk mencari rekod permohonan.</p>

        <form method="GET" action="{{ route('pmo.laporan.aktiviti-projek') }}" class="mt-4 p-4 bg-gray-50 rounded-lg border">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                
                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="projek" class="block text-sm font-medium text-gray-700">Projek:</label>
                            <select name="projek" id="projek" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value=""></option>
                                @foreach($projekOptions as $p)
                                    <option value="{{ $p }}" {{ ($input['projek'] ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Carian Bebas:</label>
                            <input type="text" name="search" id="search" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ $input['search'] ?? '' }}" placeholder="Cari seluruh maklumat...">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex space-x-2">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Cari
                        </button>
                        <a href="{{ route('pmo.laporan.aktiviti-projek') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Set Semula
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @if(request()->filled('projek') || request()->filled('search'))
    {{-- Tabel Hasil --}}
    <div class="mt-8 overflow-x-auto">
        <table id="reportTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bil</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh Permohonan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kementerian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agensi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Projek</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk Permohonan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Maklumat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Perkhidmatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trek</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($results as $index => $permohonan)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $permohonan->tarikh_mohon ? $permohonan->tarikh_mohon->format('d/m/Y') : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->kementerian }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->agensi }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->projek->Prj_Nama ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->tajuk }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->maklumat }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->kategoriPermohonan->kategori_permohonan ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->bidangKepakaran->trek ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $permohonan->bidangKepakaran->skop ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ optional($permohonan->tarikh_mohon)->year }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tiada rekod dijumpai berdasarkan kriteria carian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(function () {
    $('#reportTable').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        language: {
            emptyTable: "Tiada rekod.",
            search: "Carian Pantas:"
        },
        columnDefs: [
            { targets: 1, type: 'date' } // Mengoptimumkan susunan tarikh pada kolum ke-2
        ]
    });
});
</script>
@endpush