@extends('layouts.sidebar-pmo')

@section('header-title', 'PENJANAAN LAPORAN - LAPORAN MENGIKUT STATUS')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Laporan Permohonan Mengikut Status</h5>

    {{-- Formulir Filter --}}
    <form action="{{ route('pmo.laporan.permohonan-status') }}" method="POST" class="mb-8 p-4 border rounded-lg bg-gray-50">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Filter Tanggal --}}
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Tarikh Mula</label>
                <input type="date" id="start_date" name="start_date" value="{{ $input['start_date'] ?? '' }}"
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">Tarikh Akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ $input['end_date'] ?? '' }}"
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            {{-- Filter Status --}}
            <div>
                <label for="Status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="Status" name="Status"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">-- PILIH SEMUA --</option>
                    <option value="BARU" @selected(isset($input['Status']) && $input['Status'] == 'BARU')>BARU</option>
                    <option value="DALAM SEMAKAN" @selected(isset($input['Status']) && $input['Status'] == 'DALAM SEMAKAN')>DALAM SEMAKAN</option>
                    <option value="DISOKONG" @selected(isset($input['Status']) && $input['Status'] == 'DISOKONG')>DISOKONG</option>
                    <option value="TIDAK DISOKONG" @selected(isset($input['Status']) && $input['Status'] == 'TIDAK DISOKONG')>TIDAK DISOKONG</option>
                </select>
            </div>
        </div>
        <div class="mt-4 flex items-center space-x-3">
            <button type="submit" name="submit" value="1" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Jana Laporan
            </button>
            <a href="{{ route('pmo.laporan.permohonan-status') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Set Semula
            </a>
        </div>
    </form>

    {{-- Tabel Hasil --}}
    @if(isset($input['submit']))
    <div class="overflow-x-auto">
        <h6 class="text-lg font-semibold mb-4 text-center">
            Laporan Bagi
            @if(!empty($input['start_date']) && !empty($input['end_date']))
                Dari: {{ \Carbon\Carbon::parse($input['start_date'])->format('d-m-Y') }} Hingga: {{ \Carbon\Carbon::parse($input['end_date'])->format('d-m-Y') }}
            @endif
            @if(!empty($input['Status']))
                dan Berstatus: {{ $input['Status'] }}
            @endif
        </h6>
        <table id="reportTable" class="min-w-full divide-y divide-gray-200">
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
                @forelse ($results as $row)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $row->tarikh_mohon->format('d-m-Y') }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900">{{ $row->tajuk }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">{{ $row->name }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">{{ $row->bahagian }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $row->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tiada data dijumpai berdasarkan kriteria yang dipilih.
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
<!-- DataTables & Export Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(function(){
    $('#reportTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        order: [[0, 'desc']],
        language: {
            emptyTable: "Tiada data dijumpai.",
            search: "Carian:",
            paginate: {
                first:      "Pertama",
                last:       "Terakhir",
                next:       "Seterusnya",
                previous:   "Sebelumnya"
            },
            info: "Menunjukkan _START_ hingga _END_ dari _TOTAL_ rekod",
            infoEmpty: "Menunjukkan 0 hingga 0 dari 0 rekod",
            infoFiltered: "(ditapis dari _MAX_ jumlah rekod)",
            lengthMenu: "Tunjuk _MENU_ rekod",
        }
    });
});
</script>
@endpush
