@extends('layouts.sidebar-pmo')

@section('header-title', 'LAPORAN - SENARAI PROJEK & AKTIVITI')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Laporan Senarai Projek & Aktiviti Terkini</h2>
        <p class="text-gray-600">Pilih projek daripada senarai di bawah untuk melihat maklumat terperinci dan sejarah aktiviti.</p>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white p-4 rounded-lg shadow-sm border mb-6">
        <form action="{{ route('pmo.laporan.projek-personel-aktiviti') }}" method="GET" class="flex items-end gap-4">
            <div class="flex-1">
                <label for="id_prj" class="block text-sm font-medium text-gray-700 mb-1">Pilih Projek:</label>
                <select name="id_prj" id="id_prj" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Semua Projek --</option>
                    @foreach($allProjects as $p)
                        <option value="{{ $p->IDPrj }}" {{ request('id_prj') == $p->IDPrj ? 'selected' : '' }}>
                            {{ $p->Prj_Nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">Tapis</button>
            <a href="{{ route('pmo.laporan.projek-personel-aktiviti') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-200 transition">Set Semula</a>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden border">
        <table class="min-w-full divide-y divide-gray-200" id="projekListTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bil</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Projek</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasukan Projek (Personel) & Aktiviti</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarikh Kemaskini</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($projects as $projek)
                    <tr>
                        <td class="px-4 py-4 text-sm text-gray-900 align-top">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4 text-sm text-blue-600 font-medium align-top">
                            <a href="{{ route('pmo.laporan.projek-detail', $projek->IDPrj) }}" class="hover:underline">
                                {{ $projek->Prj_Nama }}
                            </a>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-700">
                            <div class="space-y-4">
                                @php $hasPersonel = false; @endphp
                                
                                {{-- Robust check for permohonan collection or single object --}}
                                @php 
                                    $permohonanItems = is_iterable($projek->permohonan) ? $projek->permohonan : (is_object($projek->permohonan) ? [$projek->permohonan] : []);
                                @endphp

                                @foreach($permohonanItems as $permohonan)
                                    @if(is_object($permohonan) && isset($permohonan->personel))
                                        @foreach($permohonan->personel as $person)
                                            @php $hasPersonel = true; @endphp
                                            <div class="border-l-4 border-indigo-500 pl-3 mb-4">
                                                <span class="font-bold text-gray-900 block">{{ $person->NamaPer ?? 'N/A' }}</span>
                                                <span class="text-xs text-gray-500 mb-2 block">{{ $person->EmelPer ?? '' }}</span>
                                                
                                                <ul class="mt-2 space-y-1 text-xs text-gray-600 bg-gray-50 p-2 rounded border border-gray-100">
                                                    {{-- Fixed: Using deskripsi_aktiviti and tarikh_kemaskini from your DB --}}
                                                    @forelse($person->aktivitiLogs->where('id_projek', $projek->IDPrj) as $log)
                                                        <li>
                                                            <span class="text-indigo-600 font-medium">
                                                                [{{ \Carbon\Carbon::parse($log->tarikh_kemaskini)->format('d/m/Y') }}]
                                                            </span> 
                                                            {{ $log->deskripsi_aktiviti }}
                                                        </li>
                                                    @empty
                                                        <li class="italic text-gray-400">Tiada rekod aktiviti log untuk projek ini.</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        @endforeach
                                    @endif
                                @endforeach

                                @if(!$hasPersonel)
                                    <span class="text-gray-400 italic">Tiada personel ditugaskan.</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 align-top">
                            @php
                                $latestDate = '-';
                                foreach($permohonanItems as $perm) {
                                    if(is_object($perm) && isset($perm->personel)) {
                                        foreach($perm->personel as $pers) {
                                            $log = $pers->aktivitiLogs->where('id_projek', $projek->IDPrj)->sortByDesc('tarikh_kemaskini')->first();
                                            if($log && $log->tarikh_kemaskini) {
                                                $currentLogDate = \Carbon\Carbon::parse($log->tarikh_kemaskini);
                                                if($latestDate == '-' || $currentLogDate->gt($latestDate)) {
                                                    $latestDate = $currentLogDate;
                                                }
                                            }
                                        }
                                    }
                                }
                            @endphp
                            {{ is_object($latestDate) ? $latestDate->format('d/m/Y') : $latestDate }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
{{-- Keep your existing script includes and initialization --}}
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
{{-- ... rest of your scripts ... --}}
<script>
$(function () {
    if ( ! $.fn.DataTable.isDataTable( '#projekListTable' ) ) {
        $('#projekListTable').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'excel', title: 'Senarai Projek dan Aktiviti' },
                { extend: 'pdf', title: 'Senarai Projek dan Aktiviti', orientation: 'landscape' },
                'print'
            ]
        });
    }
});
</script>
@endpush