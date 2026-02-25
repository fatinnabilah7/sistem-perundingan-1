{{-- FILE: resources/views/pmo/permohonan/show.blade.php --}}
@extends('layouts.sidebar-pmo')
@section('header-title', 'MAKLUMAT PERMOHONAN')

@section('content')

{{-- Add this style block here --}}
<style>
    /* This is the main container, now used only for layout */
    .sejarah-tindakan-list {
      width: 100%;
    }

    /* This is the new style for each individual history item */
    .history-card {
      background-color: #f9f9f9; /* A light grey background */
      border: 1px solid #ddd;     /* A subtle border */
      border-left: 5px solid #007bff; /* An accent color on the left for style */
      border-radius: 8px;       /* Rounded corners */
      padding: 16px;            /* Inner spacing */
      margin-bottom: 16px;      /* Space between each card */
      box-shadow: 0 2px 4px rgba(0,0,0,0.05); /* Optional: a soft shadow for depth */
    }

    /* Make the first card's accent color more prominent */
    .history-card:first-child {
        border-left-color: #4f46e5; /* Indigo to match your theme */
    }

    /* Optional: To make the last card have no bottom margin */
    .history-card:last-child {
      margin-bottom: 0;
    }

    /* Styling for the content inside the card for better readability */
    .history-card p, .history-card h5, .history-card ul {
      margin-top: 0;
      margin-bottom: 10px;
    }

    .history-card h5 {
      font-size: 0.875rem;
      font-weight: 600;
      color: #4b5563;
    }
    /* Added to prevent flickering of Alpine elements */
    [x-cloak] { display: none !important; }
</style>

@php
    // Definisi pembolehubah penting (elakkan undefined variable)
    $current_status = strtoupper(trim($permohonan->status ?? ''));
    $is_final_status = in_array($current_status, ['DISOKONG', 'TIDAK DISOKONG', 'BERJAYA']);

    // bidang boleh datang sebagai string "1,2,3" atau null
    $agency_bidang_ids = array_filter(explode(',', $permohonan->bidang ?? ''));

    // Peta assigned personnel untuk inisialisasi Alpine (skop_id => [{id: personel_id, peranan: role},...])
    $assignedPersonnelMap = [];
    if (!empty($permohonan->assignedPersonnel)) {
        foreach ($permohonan->assignedPersonnel as $p) {
            $skopId = $p->pivot->skop_id ?? 'general';
            $assignedPersonnelMap[$skopId][] = [
                'id' => $p->id,
                'peranan' => $p->pivot->peranan ?? 'AHLI'
            ];
        }
    }
    // Determine active skops: use old() data if validation failed, otherwise use database data
    $active_skop_ids = old('catalogpmo', $agency_bidang_ids);
    if (!is_array($active_skop_ids)) {
         $active_skop_ids = $agency_bidang_ids;
    }
    // Ensure it's a clean, non-associative array for JSON
    $active_skop_ids = array_values(array_filter($active_skop_ids));
@endphp

<div class="space-y-6">

    {{-- Bahagian 1: Maklumat Permohonan Agensi --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="px-6 py-4 flex justify-between items-center">
                <h3 class="text-md font-bold text-gray-700 mb-2 uppercase">Maklumat Permohonan Agensi</h3>
                <span class="px-3 py-1 text-sm font-medium bg-gray-200 text-gray-700 rounded-full shadow-sm">
                    {{ $permohonan->tarikh_mohon ? \Carbon\Carbon::parse($permohonan->tarikh_mohon)->format('d M Y') : 'TIADA' }}
                </span>
            </div>
            <div class="p-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase">Kementerian</label>
                        <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                            {{ optional($permohonan->kementerianInfo)->nama_kem ?? $permohonan->kementerian }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase">Agensi</label>
                        <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                            {{ optional($permohonan->agensiInfo)->nama_agensi ?? $permohonan->agensi }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase">Tarikh Mohon</label>
                        <input type="text" 
                            value="{{ $permohonan->tarikh_mohon ? \Carbon\Carbon::parse($permohonan->tarikh_mohon)->format('d/m/Y') : 'N/A' }}" 
                            class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
        <!-- <hr class="my-8"> -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 uppercase">Nama Projek</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->projek->Prj_Nama ?? 'TIADA' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 uppercase">Tajuk Permohonan</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->tajuk ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">No Rujukan Surat/Dokumen</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase0">{{ $permohonan->no_rujukan ?? 'TIADA' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">Tarikh Surat/Dokumen</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->tarikh_surat ? \Carbon\Carbon::parse($permohonan->tarikh_surat)->format('d/m/Y') : 'TIADA' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 uppercase">Keterangan Permohonan</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->catatan ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 uppercase">Kaedah Pelaksanaan</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                        {{ $permohonan->kaedahPelaksanaan->Kaedah_Plksnaan ?? 'TIADA MAKLUMAT' }}
                    </p>
                </div>

                {{-- NEW: Status Projek --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">Status Pelaksanaan Projek</label>
                    <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                        {{ $permohonan->statusProjekInfo->nama_status ?? 'TIADA MAKLUMAT' }}
                    </p>
                </div>

                {{-- NEW: Impak Projek --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">Impak Projek</label>
                    <div class="mt-1">
                        @forelse($permohonan->impak_projek_list ?? [] as $impak)
                        <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                            {{ $impak->keterangan_impak }}
                        </p>
                        @empty
                            <p class="mt-1 font-bold text-gray-800 uppercase">TIADA MAKLUMAT IMPAK</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!--<hr class="border-gray-200"> -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-600 mb-2 uppercase">Kategori Permohonan Dipohon</h4>
                        <ul class="space-y-1 list-disc list-inside">
                            @forelse($permohonan->kategori_permohonan_list ?? [] as $kategori)
                                <li class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $kategori->kategori_permohonan }}</li>
                            @empty
                                <li class="text-gray-500">- Tiada -</li>
                            @endforelse
                        </ul>
                    </div>
            </div>
        </div>  
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-600 mb-2 uppercase">Skop Perkhidmatan Dipohon</h4>
                        <ul class="space-y-1 list-disc list-inside">
                            @forelse($permohonan->skop_perkhidmatan_list ?? [] as $skop)
                                <li class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $skop->skop }}</li>
                            @empty
                                <li class="text-gray-500">- Tiada -</li>
                            @endforelse
                        </ul>
                    </div>
            </div>
        </div>
            <!-- <hr class="border-gray-200"> -->
        
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-6">
                <h3 class="text-md font-bold text-gray-700 mb-2 uppercase">
                    Pegawai Bertanggungjawab (Agensi)
                </h3>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div>
                            <label class="block font-bold text-gray-500 uppercase">Nama</label>
                            <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-500 uppercase">Jawatan</label>
                            <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->jawatan ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-500 uppercase">No. Telefon</label>
                            <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">{{ $permohonan->tel ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-500 uppercase">Emel</label>
                            <p class="mt-1 text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2">{{ $permohonan->email ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-6">
                <h3 class="text-md font-bold text-gray-700 mb-2 uppercase">Fail Lampiran Agensi</h3>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <div class="border rounded-md p-4 bg-gray-50 shadow-inner">
                        <ul id="file-list" class="list-disc list-inside space-y-1">
                            @forelse ($permohonan->files as $file)
                                <li id="file-item-{{ $file->id }}" class="mb-1">
                                    <a href="{{ asset('storage/permohonan_files/' . $file->encrypted_name) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                        {{ $file->original_name }}
                                    </a>
                                </li>
                            @empty
                                <li class="text-gray-500">Tiada fail dilampirkan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    {{-- Bahagian 2: Sejarah Tindakan PMO --}}
    <div class="p-6 sejarah-tindakan-list bg-white rounded-lg shadow-md border border-gray-200 mt-6">
        <h3 class="text-md font-bold text-gray-700 mb-2 uppercase">Sejarah Tindakan & Sejarah Keputusan PMO</h3>
        @forelse($permohonan->statusHistory ?? [] as $history)
            <div class="history-card mb-6 border rounded-lg overflow-hidden">
                <p class="font-black text-indigo-900 text-lg bg-indigo-50 p-3 uppercase tracking-wide">
                    {{ $history->status }}
                </p>

                <div class="p-4 bg-white">
                    <p class="text-xs text-gray-500 mb-3 font-medium">
                        Dikemas kini pada {{ \Carbon\Carbon::parse($history->datetime)->format('d M Y, h:i A') }} oleh <span class="text-indigo-600">{{ $history->user }}</span>
                    </p>

                    <div class="space-y-2 text-sm">
                        @if($history->no_ddms)
                            <div><strong class="uppercase">No Rujukan DDMS:</strong> <span class="font-bold">{{ $history->no_ddms }}</span></div>
                        @endif

                        @if(in_array(strtoupper($history->status), ['DISOKONG', 'TIDAK DISOKONG']) && $history->tarikh_keputusan)
                            <div class="text-red-600 font-black uppercase"><strong>Tarikh Keputusan:</strong> {{ \Carbon\Carbon::parse($history->tarikh_keputusan)->format('d/m/Y') }}</div>
                        @endif

                        @if($history->remark)
                            <div class="uppercase"><strong>Catatan/Keterangan:</strong> {{ $history->remark }}</div>
                        @endif

                        @if($history->ulasan)
                            <div class="bg-yellow-50 p-2 rounded border border-yellow-100 mt-2 uppercase text-yellow-800 font-bold"><strong>Ulasan Mesyuarat:</strong> {{ $history->ulasan }}</div>
                        @endif

                        {{-- TAMBAHAN: PAPARAN FAIL PMO BERDASARKAN SEJARAH --}}
                        @php
                            // Decode fail semakan
                            $rawSemakan = $history->getAttributes()['file_name'] ?? $history->file_name;
                            $filesSemakan = is_string($rawSemakan) ? json_decode($rawSemakan, true) : (is_array($rawSemakan) ? $rawSemakan : []);

                            // Decode fail keputusan
                            $rawKeputusan = $history->getAttributes()['nama_fail2'] ?? $history->nama_fail2;
                            $filesKeputusan = is_string($rawKeputusan) ? json_decode($rawKeputusan, true) : (is_array($rawKeputusan) ? $rawKeputusan : []);
                        @endphp

                        @if(!empty($filesSemakan))
                        <div class="mt-4 border-t pt-3">
                            <label class="block text-xs font-black text-gray-500 uppercase mb-1 tracking-tighter">Lampiran Dokumen</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($filesSemakan as $fSem)
                                    @php $pathS = is_array($fSem) ? ($fSem['path'] ?? null) : $fSem; $nameS = is_array($fSem) ? ($fSem['name'] ?? 'Fail Semakan') : $fSem; @endphp
                                    <a href="{{ asset('storage/pmo_files/semakan/' . $pathS) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-md border border-blue-200 text-xs font-bold uppercase shadow-sm hover:bg-blue-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        {{ $nameS }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if(!empty($filesKeputusan))
                        <div class="mt-3 border-t pt-3">
                            <label class="block text-xs font-black text-gray-500 uppercase mb-1 tracking-tighter">Lampiran Surat</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($filesKeputusan as $fKep)
                                    @php $pathK = is_array($fKep) ? ($fKep['path'] ?? null) : $fKep; $nameK = is_array($fKep) ? ($fKep['name'] ?? 'Surat Keputusan') : $fKep; @endphp
                                    <a href="{{ asset('storage/pmo_files/keputusan/' . $pathK) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-md border border-green-200 text-xs font-bold uppercase shadow-sm hover:bg-green-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $nameK }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                @if(in_array(strtoupper($history->status), ['DISOKONG', 'TIDAK DISOKONG']))
                <div class="border-t bg-gray-50 p-4">
                    <h4 class="text-xs font-black mb-3 uppercase text-indigo-700 tracking-widest">Senarai Personel Dilantik (Mengikut Skop)</h4>
                    <div class="overflow-x-auto rounded-lg border border-gray-300">
                        <table class="table-auto w-full text-sm">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-3 py-2 border-r text-left uppercase font-black text-gray-600">Skop</th>
                                    <th class="px-3 py-2 border-r text-left uppercase font-black text-gray-600">Nama Personel & Emel</th>
                                    <th class="px-3 py-2 border-r text-left uppercase font-black text-gray-600">Jawatan</th>
                                    <th class="px-3 py-2 text-center uppercase font-black text-gray-600">Peranan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @forelse($permohonan->assignedPersonnel as $personel)
                                    <tr class="hover:bg-indigo-50 transition-colors border-t">
                                        <td class="px-3 py-2 font-black text-gray-800 uppercase">
                                            {{ $personel->skop_nama ?? (optional($personel->pivot->skop)->skop ?? '-') }}
                                        </td>
                                        <td class="px-3 py-2">
                                            <div class="font-black text-gray-900 uppercase">{{ $personel->NamaPer }}</div>
                                            <div class="text-xs text-blue-600 font-mono">
                                                {{ $personel->EmelPer ? $personel->EmelPer . '@jdn.gov.my' : (str_replace(' ', '', strtolower($personel->NamaPer)) . '@jdn.gov.my') }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 uppercase text-xs font-semibold text-gray-500">
                                            {{ $personel->JawatanPer }}
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <span class="px-3 py-1 rounded shadow-sm text-xs font-black {{ $personel->pivot->peranan == 'KETUA' ? 'bg-red-100 text-red-700 border border-red-200' : ($personel->pivot->peranan == 'PENYELARAS' ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-green-100 text-green-700 border border-green-200') }}">
                                                {{ $personel->pivot->peranan ?? 'AHLI' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="border text-center py-4 text-gray-400 font-bold">Tiada personel dilantik bagi rekod sejarah ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Bahagian Kategori & Bidang Diluluskan --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 p-3 bg-white rounded-lg border shadow-sm">
                        <div>
                            <h5 class="font-black text-xs uppercase text-gray-400 mb-1 tracking-tighter">Kategori Permohonan (Keputusan Muktamad)</h5>
                            @php $kategori = $history->kategoriPermohonan; @endphp
                            @if($kategori)
                                <p class="text-indigo-900 text-sm font-black uppercase">{{ $kategori->kategori_permohonan }}</p>
                            @else
                                <p class="text-gray-400 text-xs">- Tiada maklumat kategori -</p>
                            @endif
                        </div>

                        <div>
                            <h5 class="font-black text-xs uppercase text-gray-400 mb-1 tracking-tighter">Bidang/Skop Diluluskan (Keputusan Muktamad)</h5>
                            @php $bidangList = $history->bidangList ?? collect(); @endphp
                            @if($bidangList->isNotEmpty())
                                <ul class="list-none space-y-1">
                                    @foreach($bidangList as $bidang)
                                        <li class="font-black text-sm text-indigo-900 uppercase flex items-center">
                                            <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                            {{ $bidang->skop }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-400 text-xs">- Tiada maklumat bidang -</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        @empty
            <div class="p-10 text-center bg-gray-50 border-2 border-dashed rounded-lg">
                <p class="text-gray-400 font-bold uppercase tracking-widest">Tiada rekod sejarah tindakan PMO ditemui bagi permohonan ini.</p>
            </div>
        @endforelse
    </div>

    {{-- Bahagian 3: Borang Tindakan PMO --}}
    @if(!$is_final_status)
    <div class="bg-white rounded-lg shadow-lg border-2 border-indigo-100 overflow-hidden" x-data="pmoFormHandler()">
        @if ($errors->any())
            <div class="p-4 bg-red-100 border-b border-red-200 text-red-700">
                <h3 class="font-black uppercase text-sm mb-2">Ralat Pengesahan Borang:</h3>
                <ul class="list-disc list-inside text-xs font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="px-6 py-4 bg-gray-50 border-b flex items-center">
            <div class="p-2 bg-indigo-600 rounded-lg mr-3 shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 22 22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </div>
            <h3 class="text-md font-bold text-gray-700 mb-2 uppercase">Tindakan PMO</h3>
        </div>

        <form action="{{ route('pmo.permohonan.update', $permohonan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="assigned_personnel" :value="JSON.stringify(selectedPersonnel)">

            <div class="p-6 space-y-8">

                {{-- Dropdown Status --}}
                <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100">
                    <label for="status_terkini" class="block text-sm font-bold text-indigo-700 uppercase mb-2 text-center">Kemaskini Status Permohonan Semasa <span class="text-red-600">*</span></label>
                    <select id="status_terkini" name="status_terkini" class="mt-1 block w-full rounded-md border-gray-300 shadow-md focus:ring-indigo-400 focus:border-indigo-500 uppercase font-bold py-3 text-center text-indigo-500" x-model="selectedStatus" required>
                        <option value="" selected disabled>-- SILA PILIH STATUS --</option>
                        @if(in_array($current_status, ['DALAM SEMAKAN', 'PERBINCANGAN']))
                            <option value="DISOKONG">DISOKONG / BERJAYA</option>
                            <option value="TIDAK DISOKONG">TIDAK DISOKONG / DITOLAK</option>
                        @else
                            <option value="PERBINCANGAN">PERLU PERBINCANGAN AWAL</option>
                            <option value="DALAM SEMAKAN">TIDAK PERLU PERBINCANGAN AWAL (TERUS SEMAKAN)</option>
                            <option value="DISOKONG">DISOKONG / BERJAYA</option>
                            <option value="TIDAK DISOKONG">TIDAK DISOKONG / DITOLAK</option>
                        @endif
                    </select>
                </div>

                {{-- LOGIK CHECKBOX MESYUARAT --}}
                @if($current_status === 'PERBINCANGAN')
                    <template x-if="selectedStatus === 'DISOKONG' || selectedStatus === 'TIDAK DISOKONG'">
                        <div class="p-5 border-2 border-blue-200 rounded-xl bg-blue-50 space-y-4 shadow-sm" x-transition>
                            <div class="flex items-center p-2 bg-blue-100 rounded-lg">
                                <input id="chkbox_mesyuarat" name="chkbox" type="checkbox" x-model="showMeetingDetails" class="h-6 w-6 text-blue-600 border-blue-300 rounded focus:ring-blue-500 shadow-sm cursor-pointer">
                                <label for="chkbox_mesyuarat" class="ml-3 text-sm font-black text-blue-900 uppercase cursor-pointer select-none">Maklumat Mesyuarat / Taklimat / Perbincangan (Jika Berkenaan)</label>
                            </div>

                            <div x-show="showMeetingDetails" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-blue-200 font-bold uppercase text-xs">
                                <div>
                                    <label class="block text-blue-700 mb-1">Tarikh Mesyuarat Dijalankan</label>
                                    <input type="date" name="tarikh_mesyuarat" class="mt-1 block w-full rounded-md border-blue-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-bold">
                                </div>
                                <div>
                                    <label class="block text-blue-700 mb-1">Muat Naik Fail/Minit Mesyuarat</label>
                                    <input type="file" name="files_mesyuarat[]" multiple class="mt-1 block w-full text-xs text-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-blue-700 mb-1">Ringkasan Ulasan / Keputusan Mesyuarat</label>
                                    <textarea name="ulasan" rows="3" class="mt-1 block w-full rounded-md border-blue-300 shadow-sm uppercase font-bold text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="MASUKKAN ULASAN MESYUARAT DI SINI..."></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                @endif

                {{-- Bahagian Khas Untuk Status 'DISOKONG' --}}
                <div x-show="selectedStatus === 'DISOKONG'" x-cloak x-transition class="p-5 border-2 border-green-100 rounded-xl bg-green-50 space-y-8 shadow-inner">
                    <h4 class="text-md font-bold text-green-600 uppercase border-b-2 border-green-200 pb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                        Pengesahan Kategori & Pelantikan Personel
                    </h4>

                    {{-- Kategori radio --}}
                    <div>
                        <label class="block text-sm font-black text-green-900 mb-3 uppercase tracking-tighter">1. Sahkan Kategori Keputusan Permohonan</label>
                        <div class="border rounded-lg overflow-hidden bg-white shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($allKategoriPermohonan as $kat)
                                        <tr class="hover:bg-green-50 transition-colors">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center">
                                                    <input id="kat-{{$kat->id}}" name="kgg" type="radio" value="{{ $kat->id }}" @if(old('kgg') ? old('kgg') == $kat->id : ($permohonan->kategori == $kat->id)) checked @endif class="h-5 w-5 text-green-600 border-gray-300 rounded-full focus:ring-green-500 cursor-pointer shadow-sm">
                                                    <label for="kat-{{$kat->id}}" class="ml-3 block text-sm font-bold text-gray-800 uppercase cursor-pointer">{{ $kat->kategori_permohonan }}</label>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Skop checkbox --}}
                    <div>
                        <label class="block text-sm font-black text-green-900 mb-3 uppercase tracking-tighter">2. Sahkan Skop Perkhidmatan & Lantik Personel Bertugas</label>
                        <div class="border rounded-lg overflow-hidden bg-white shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($allKategoriPerkhidmatan as $skop)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4">
                                                <div class="flex items-center">
                                                    <input id="skop-{{$skop->id}}" name="catalogpmo[]" type="checkbox" value="{{ $skop->id }}" @change="togglePersonnelButton({{ $skop->id }})" @if(old('catalogpmo') ? in_array($skop->id, old('catalogpmo')) : in_array($skop->id, $agency_bidang_ids)) checked @endif class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer">
                                                    <label for="skop-{{$skop->id}}" class="ml-3 block text-sm font-bold text-gray-900 uppercase cursor-pointer leading-tight">{{ $skop->skop }}</label>
                                                </div>
                                            </td>

                                            <td class="px-4 py-4 text-sm text-center">
                                                <button type="button" @click="openPersonnelModal({{ $skop->id }}, '{{ addslashes($skop->skop) }}')" :disabled="!isPersonnelButtonEnabled({{ $skop->id }})" class="inline-flex items-center px-4 py-2 text-xs font-black font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:bg-gray-300 uppercase shadow-sm transition-all transform hover:scale-105 active:scale-95">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                    Pilih Personel
                                                </button>
                                                <template x-if="selectedPersonnel[{{ $skop->id }}]?.length > 0">
                                                    <div class="mt-1">
                                                        <span class="px-2 py-0.5 text-[10px] font-black bg-green-100 text-green-700 rounded-full border border-green-200" x-text="`${selectedPersonnel[{{ $skop->id }}].length} PEGAWAI DIPILIH`"></span>
                                                    </div>
                                                </template>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
{{-- Maklumat Surat & Rujukan --}}
<div class="p-5 border border-gray-200 rounded-xl bg-gray-50 space-y-6 shadow-sm" x-show="selectedStatus !== 'PERBINCANGAN' && selectedStatus !== 'DALAM SEMAKAN'" 
     x-cloak x-transition>
    
    <div class="grid grid-cols-1 gap-6">
        <div>
            <label for="tajuk_surat" class="block text-sm font-bold text-gray-700 uppercase mb-1">Tajuk Surat</label>
            <textarea name="tajuk_surat" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" rows="2" placeholder="MASUKKAN TAJUK SURAT YANG AKAN DIHANTAR KEPADA AGENSI...">{{ old('tajuk_surat') }}</textarea>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-sm">
        <div>
            <label for="no_rujukan" class="block font-bold text-gray-700 uppercase mb-1">No Rujukan DDMS JDN (Dibalas)</label>
            <input type="text" name="no_rujukan" value="{{ old('no_rujukan', $permohonan->latestStatus->no_ddms ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="CTH: JDN.PMO.100-1/1(1)">
        </div>

        <div>
            <label for="tarikh_keputusan" class="block font-bold text-gray-700 uppercase mb-1">Tarikh Keputusan</label>
            <input type="date" name="tarikh_keputusan" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
    </div>
    </div>

    <div>
        <label for="catatan2" class="block text-sm font-bold text-gray-700 uppercase mb-1">Catatan / Ulasan </label>
        <textarea name="catatan2" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" rows="3" placeholder="MASUKKAN CATATAN TAMBAHAN JIKA PERLU...">{{ old('catatan2', $permohonan->latestStatus->remark ?? '') }}</textarea>
    </div>

                {{-- Notifikasi e-mel --}}
                <div class="mt-6 flex items-center p-4 bg-indigo-400 rounded-xl shadow-lg border-2 border-indigo-700">
                    <input id="notify_pic" name="notify_pic" type="checkbox" value="1" 
                           class="focus:ring-white h-6 w-6 text-indigo-600 border-white rounded shadow-sm cursor-pointer">
                    <div class="ml-4">
                        <label for="notify_pic" class="font-black text-white uppercase text-sm cursor-pointer select-none">Hantar Makluman E-Mel Automatik</label>
                        <p class="text-indigo-100 text-[10px] font-bold uppercase">Sistem akan menghantar e-mel rasmi kepada PIC Agensi & semua Personel PMO yang dilantik.</p>
                    </div>
                </div>

                {{-- Upload fail semakan --}}
                <div x-show="selectedStatus === 'PERBINCANGAN' || selectedStatus === 'DALAM SEMAKAN'" x-cloak x-transition class="bg-gray-100 p-4 rounded-lg border-2 border-dashed border-gray-300">
                    <label class="block text-sm font-black text-gray-700 uppercase mb-2">Muat Naik Dokumen</label>
                    <input x-ref="fileInputSemakan" name="files_semakan[]" type="file" @change="handleFileSelect($event, 'filesSemakan')" multiple class="hidden">
                    <button type="button" @click="$refs.fileInputSemakan.click()" class="px-4 py-2 bg-gray-600 text-white rounded font-black text-xs uppercase hover:bg-gray-700 shadow-sm">Pilih Fail Semakan</button>
                    
                    <div x-show="filesSemakan.length > 0" class="mt-3 bg-white rounded border overflow-hidden">
                        <table class="min-w-full text-xs">
                            <thead class="bg-gray-200 font-black"><tr><th class="p-2 text-left uppercase">Nama Fail</th><th class="p-2 text-center uppercase w-10">Hapus</th></tr></thead>
                            <tbody>
                                <template x-for="(file, index) in filesSemakan" :key="index">
                                    <tr class="border-t"><td class="p-2 font-bold" x-text="file.name"></td><td class="p-2 text-center"><button type="button" @click="removeFile(index, 'filesSemakan')" class="text-red-600 font-black text-lg">&times;</button></td></tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Upload fail keputusan --}}
                <div x-show="selectedStatus === 'DISOKONG' || selectedStatus === 'TIDAK DISOKONG'" x-cloak x-transition class="bg-gray-100 p-4 rounded-lg border-2 border-dashed border-gray-300">
                    <label class="block text-sm font-black text-gray-700 uppercase mb-2 text-black-600">Muat Naik Surat</label>
                    <input x-ref="fileInputKeputusan" name="files_keputusan[]" type="file" @change="handleFileSelect($event, 'filesKeputusan')" multiple class="hidden">
                    <button type="button" @click="$refs.fileInputKeputusan.click()" class="px-4 py-2 bg-indigo-400 text-white rounded font-black text-xs uppercase hover:bg-black-700 shadow-sm">Pilih Surat Keputusan</button>
                    
                    <div x-show="filesKeputusan.length > 0" class="mt-3 bg-white rounded border overflow-hidden">
                        <table class="min-w-full text-xs">
                            <thead class="bg-gray-200 font-black"><tr><th class="p-2 text-left uppercase">Nama Fail</th><th class="p-2 text-center uppercase w-10">Hapus</th></tr></thead>
                            <tbody>
                                <template x-for="(file, index) in filesKeputusan" :key="index">
                                    <tr class="border-t"><td class="p-2 font-bold" x-text="file.name"></td><td class="p-2 text-center"><button type="button" @click="removeFile(index, 'filesKeputusan')" class="text-red-600 font-black text-lg">&times;</button></td></tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="px-6 py-5 bg-gray-50 border-t-2 border-indigo-100 flex justify-end space-x-4">
                <button type="button" onclick="window.history.back()" class="px-5 py-2.5 border-2 border-gray-300 rounded-lg font-black text-gray-600 hover:bg-gray-100 uppercase text-xs tracking-widest transition-all">Kembali</button>
                <button type="submit" class="px-8 py-2.5 bg-indigo-600 text-white rounded-lg font-black hover:bg-indigo-700 uppercase text-xs tracking-widest shadow-lg shadow-indigo-200 transition-all transform active:scale-95">Simpan & Muktamadkan Rekod</button>
            </div>

        </form>


        {{-- Modal Personel (Alpine-driven) --}}
        <div x-show="personnelModalOpen" @keydown.escape.window="closePersonnelModal()" x-cloak class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-[100] p-4 backdrop-blur-sm">
            <div @click.away="closePersonnelModal()" class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full border-t-[12px] border-indigo-600 transform transition-all overflow-hidden">
                <div class="px-6 py-5 border-b flex justify-between items-center bg-gray-50">
                    <div>
                        <h3 class="text-xl font-black text-indigo-900 uppercase" x-text="`Lantikan Personel Bagi Skop:`"></h3>
                        <p class="text-indigo-600 font-bold text-sm uppercase" x-text="modalTitle"></p>
                    </div>
                    <button @click="closePersonnelModal()" type="button" class="text-4xl text-gray-400 hover:text-red-600 font-light transition-colors leading-none">&times;</button>
                </div>

                <div class="p-6 max-h-[65vh] overflow-y-auto bg-white">
                    <div x-show="loadingPersonnel" class="flex flex-col items-center py-12">
                        <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-indigo-600 mb-4"></div>
                        <p class="text-indigo-900 font-black uppercase animate-pulse">Sila Tunggu, Sedang Menarik Data Pegawai...</p>
                    </div>

                    <div x-show="!loadingPersonnel" class="rounded-xl border border-gray-200 shadow-sm overflow-hidden font-bold">
                        <table class="min-w-full divide-y divide-gray-200 uppercase">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-[10px] font-black text-gray-500 uppercase ">Pilih</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-black text-gray-500 uppercase ">Maklumat Pegawai & Emel Rasmi</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-black text-gray-500 uppercase  w-1/3">Tetapan Peranan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="person in personnelList" :key="person.id">
                                    <tr class="hover:bg-indigo-50 transition-colors group">
                                        <td class="px-4 py-4 text-center">
                                            <input type="checkbox" :value="person.id" x-model="modalSelectionIds" class="h-6 w-6 text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500 cursor-pointer">
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="text-sm font-black text-gray-900 uppercase group-hover:text-indigo-700 transition-colors" x-text="person.name"></div>
                                            <div class="text-[11px] text-black-600 font-mono flex items-center mt-1">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                <span x-text="person.email ? person.email + '@jdn.gov.my' : (person.name.toLowerCase().replace(/\s+/g, '') + '@jdn.gov.my')"></span>
                                            </div>
                                            <div class="text-[10px] text-gray-500 font-bold uppercase mt-1 tracking-tighter" x-text="person.jawatan"></div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <select x-model="modalRoles[person.id]" class="text-xs font-black border-2 border-gray-200 rounded-lg p-2 w-full focus:ring-indigo-500 focus:border-indigo-500 bg-white shadow-sm uppercase" :disabled="!modalSelectionIds.includes(person.id.toString()) && !modalSelectionIds.includes(person.id)">
                                                <option value="AHLI">AHLI / AHLI PASUKAN</option>
                                                <option value="KETUA">KETUA / KETUA PASUKAN</option>
                                                <option value="PENYELARAS">PENYELARAS / URUSETIA</option>
                                            </select>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 py-5 bg-gray-50 flex justify-end space-x-3 border-t">
                    <button @click="closePersonnelModal()" type="button" class="px-5 py-2.5 border-2 border-gray-300 rounded-xl font-black text-gray-600 hover:bg-gray-200 uppercase text-xs tracking-widest transition-all">Batalkan</button>
                    <button @click="confirmPersonnelSelection()" type="button" class="px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-black hover:bg-indigo-700 uppercase text-xs tracking-widest shadow-lg shadow-indigo-200 transition-all transform active:scale-95">Sahkan Lantikan</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    function pmoFormHandler() {
        return {
            selectedStatus: '{{ old('status_terkini', '') }}',
            showMeetingDetails: false, // State untuk checkbox mesyuarat
            personnelModalOpen: false,
            loadingPersonnel: false,
            personnelList: [],
            modalTitle: '',
            enabledPersonnelButtons: @json($active_skop_ids).map(id => id.toString()),
            selectedPersonnel: @json($assignedPersonnelMap),
            modalSelectionIds: [],
            modalRoles: {},
            currentSkopId: null,

            filesSemakan: [],
            filesKeputusan: [],

            handleFileSelect(event, fileListType) {
                const selectedFiles = Array.from(event.target.files);
                const existingFiles = this[fileListType] || [];
                const newFiles = selectedFiles.filter(file => !existingFiles.some(existing => existing.name === file.name && existing.size === file.size));
                this[fileListType] = [...existingFiles, ...newFiles];
                this.updateFileInput(event.target, this[fileListType]);
            },

            removeFile(index, fileListType) {
                const refMap = {
                    filesSemakan: this.$refs.fileInputSemakan,
                    filesKeputusan: this.$refs.fileInputKeputusan,
                };
                const inputRef = refMap[fileListType];
                this[fileListType].splice(index, 1);
                this.updateFileInput(inputRef, this[fileListType]);
            },

            updateFileInput(inputRef, files) {
                if (!inputRef) return;
                const dataTransfer = new DataTransfer();
                files.forEach(file => dataTransfer.items.add(file));
                inputRef.files = dataTransfer.files;
            },

            togglePersonnelButton(skopId) {
                const key = skopId.toString();
                const idx = this.enabledPersonnelButtons.indexOf(key);
                if (idx > -1) { 
                    this.enabledPersonnelButtons.splice(idx, 1);
                    delete this.selectedPersonnel[key];
                } else { this.enabledPersonnelButtons.push(key); }
            },
            isPersonnelButtonEnabled(skopId) { return this.enabledPersonnelButtons.includes(skopId.toString()); },
            openPersonnelModal(skopId, skopName) {
                this.personnelModalOpen = true;
                this.loadingPersonnel = true;
                this.modalTitle = skopName;
                this.currentSkopId = skopId;
                const existing = this.selectedPersonnel[skopId] || [];
                this.modalSelectionIds = existing.map(p => p.id.toString());
                this.modalRoles = {};
                existing.forEach(p => { this.modalRoles[p.id] = p.peranan; });

                fetch(`{{ route('pmo.personnel.by_category', ['skopId' => '__SKOPID__']) }}`.replace('__SKOPID__', skopId))
                    .then(r => r.json())
                    .then(data => {
                        this.personnelList = data;
                        data.forEach(p => { if(!this.modalRoles[p.id]) this.modalRoles[p.id] = 'AHLI'; });
                        this.loadingPersonnel = false;
                    })
                    .catch(err => {
                        console.error('Error fetching personnel:', err);
                        this.loadingPersonnel = false;
                    });
            },
            confirmPersonnelSelection() {
                this.selectedPersonnel[this.currentSkopId] = this.modalSelectionIds.map(id => ({ id: parseInt(id), peranan: this.modalRoles[id] }));
                this.personnelModalOpen = false;
            },
            closePersonnelModal() { this.personnelModalOpen = false; }
        }
    }
</script>
@endpush