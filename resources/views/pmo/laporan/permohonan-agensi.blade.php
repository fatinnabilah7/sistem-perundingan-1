@extends('layouts.sidebar-pmo')

@section('header-title', 'PENJANAAN LAPORAN - LAPORAN MENGIKUT AGENSI')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
        border-color: #d1d5db !important;
        padding-top: 4px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
</style>
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Laporan Permohonan Mengikut Tarikh, Kementerian dan Agensi</h5>

    {{-- Form Filter --}}
    <form method="POST" action="{{ route('pmo.laporan.permohonan-agensi') }}">
        @csrf
        <div class="grid grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tarikh Mula</label>
                <input type="date" name="tarikh_mula"
                       value="{{ old('tarikh_mula', request('tarikh_mula') ?? '') }}"
                       class="form-control">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tarikh Akhir</label>
                <input type="date" name="tarikh_akhir"
                       value="{{ old('tarikh_akhir', request('tarikh_akhir') ?? '') }}"
                       class="form-control">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kementerian</label>
                <select name="kementerian" id="kementerian" class="form-control">
                    <option value="">-- SEMUA KEMENTERIAN --</option>
                    @if(isset($kementerianList))
                        @foreach ($kementerianList as $k)
                            {{-- $k may be string (pluck) or object; handle both --}}
                            @php
                                $val = is_object($k) ? ($k->kod_kem ?? $k->nama_kem ?? reset($k)) : $k;
                                $label = is_object($k) ? ($k->nama_kem ?? $k->kementerian ?? $k) : $k;
                            @endphp
                            <option value="{{ $val }}" {{ (string)request('kementerian') === (string)$val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Agensi</label>
                <select name="agensi" id="agensi" class="form-control">
                    <option value="">-- SEMUA AGENSI --</option>
                    @if(isset($agensiList))
                        @foreach ($agensiList as $a)
                            @php
                                $val = is_object($a) ? ($a->kod_agensi ?? $a->nama_agensi ?? reset($a)) : $a;
                                $label = is_object($a) ? ($a->nama_agensi ?? $a->agensi ?? $a) : $a;
                            @endphp
                            <option value="{{ $val }}" {{ (string)request('agensi') === (string)$val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="flex gap-2 mb-6">
            <button type="submit" class="inline-flex items-center px-4 py-2 rounded bg-indigo-600 text-white">Jana Laporan</button>
            <a href="{{ route('pmo.laporan.permohonan-agensi') }}" class="inline-flex items-center px-4 py-2 rounded bg-gray-200 text-gray-800">Set Semula</a>
        </div>
    </form>

    {{-- Normalize rows variable: supports either $data or $results from controller --}}
    @php
        $rows = $data ?? $results ?? collect();
    @endphp

    {{-- Display Report --}}
    @if($rows->count())
        <div class="overflow-x-auto">
            <table id="reportTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh Mohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tajuk Permohonan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pegawai Agensi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bahagian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Projek</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ isset($row->tarikh_mohon) ? \Carbon\Carbon::parse($row->tarikh_mohon)->format('d-m-Y') : '' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $row->tajuk ?? '' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $row->name ?? $row->pegawai_agensi ?? '' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $row->bahagian ?? '' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $row->status ?? '' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $row->Prj_Nama ?? $row->Prj_Nama ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center text-sm text-gray-500 mt-6">Tiada rekod dijumpai berdasarkan kriteria yang dipilih.</div>
    @endif

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(function(){
    // Init select2 safely
    // if ($('#kementerian').length) $('#kementerian').select2({width: '100%'});
    // if ($('#agensi').length) $('#agensi').select2({width: '100%'});

    // DataTable
    if ($('#reportTable').length) {
        $('#reportTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            order: [[0, 'desc']],
            language: {
                emptyTable: "Tiada data dijumpai.",
                search: "Carian:",
                paginate: { first: "Pertama", last: "Terakhir", next: "Seterusnya", previous: "Sebelumnya" },
                info: "Menunjukkan _START_ hingga _END_ dari _TOTAL_ rekod",
                infoEmpty: "Menunjukkan 0 hingga 0 dari 0 rekod",
                infoFiltered: "(ditapis dari _MAX_ jumlah rekod)",
                lengthMenu: "Tunjuk _MENU_ rekod",
            }
        });
    }
});
</script>
@endpush
