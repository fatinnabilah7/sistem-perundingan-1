{{-- FILE: resources/views/permohonan/show.blade.php --}}
@extends('layouts.sidebar-agensi')

@section('header-title', 'MAKLUMAT PERMOHONAN')

@php
    // 1. Semak status permohonan. 'BARU' bermakna PMO belum memberi maklum balas.
    $isPmoResponded = $permohonan->status_bersih != 'BARU';
@endphp

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@section('content')
<!-- <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300"> -->

    {{-- Form update untuk agensi mengemaskini maklumat jika status masih BARU --}}
    <form action="{{ route('agency.permohonan.update', $permohonan->id) }}" method="POST" enctype="multipart/form-data" x-ref="editForm">
        @csrf
        @method('PUT')

    <div class="space-y-8" x-data="{
        isEditing: false,
        isPmoResponded: {{ $isPmoResponded ? 'true' : 'false' }},

        deleteFile(fileId, deleteUrl) {
            if (!confirm('Adakah anda pasti mahu memadam fail ini?')) {
                return;
            }

            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const el = document.getElementById('file-item-' + fileId);
                    if (el) el.remove();
                    alert(data.message);
                } else {
                    alert('Ralat: ' + data.message);
                }
            })
            .catch(() => {
                alert('Ralat teknikal. Sila cuba lagi.');
            });
        }
     }">
<!-- <div> -->
                    {{-- BAHAGIAN 1: TINDAKAN AGENSI --}}
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div>
                            <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Tindakan Agensi</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 uppercase">Kementerian</label>
                                    <input type="text" value="{{ strtoupper($permohonan->kementerian) }}" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" disabled>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 uppercase">Agensi</label>
                                    <input type="text" value="{{ strtoupper($permohonan->agensi) }}" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" disabled>
                                </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Tarikh Mohon</label>
                            
                            <div x-show="!isEditing || isPmoResponded">
                                <input type="text"
                                    value="{{ $permohonan->tarikh_mohon ? \Carbon\Carbon::parse($permohonan->tarikh_mohon)->format('d/m/Y') : 'N/A' }}"
                                    class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase"
                                    disabled>
                            </div>

                            <div x-show="isEditing && !isPmoResponded" x-cloak>
                                <input type="date" name="tarikh_mohon"
                                    value="{{ $permohonan->tarikh_mohon ? \Carbon\Carbon::parse($permohonan->tarikh_mohon)->format('Y-m-d') : date('Y-m-d') }}"
                                    class="mt-1 block w-full text-sm text-gray-800 bg-white border-2 border-gray-400 rounded-md px-3 py-2 uppercase"
                                    :disabled="!isEditing || isPmoResponded">
                            </div>
                        </div>
                    </div>
                    </div>
                    </div>
                    <!-- <hr class="my-8"> -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 uppercase">Nama Projek</label>

                                <div x-show="isEditing && !isPmoResponded" x-cloak>
                                    <select name="prj" class="mt-2 block w-full rounded-lg
                                        border-2 border-gray-400
                                        bg-gray-50
                                        px-4 py-3
                                        text-sm font-semibold text-gray-900 uppercase
                                        shadow-sm
                                        focus:outline-none
                                        focus:border-indigo-400
                                        focus:ring-2 focus:ring-indigo-200">
                                        <option value="">Sila Pilih Projek</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->IDPrj }}" @if ($project->IDPrj == $permohonan->IDPrj) selected @endif>
                                                {{ $project->Prj_Nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div x-show="!isEditing || isPmoResponded">
                                    <input type="text" value="{{ strtoupper(optional($permohonan->projek)->Prj_Nama ?? 'TIADA') }}"
                                        class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" disabled>
                                </div>
                            </div>
                        

                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 uppercase">Tajuk Permohonan</label>
                                <textarea name="tajuk" rows="2" class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2 uppercase border-2 border-gray-400"
                                        :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                        :disabled="!isEditing || isPmoResponded">{{ strtoupper($permohonan->tajuk) }}</textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 uppercase">Keterangan Permohonan</label>
                                <textarea name="catatan" rows="3" class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2 uppercase border-2 border-gray-400"
                                        :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                        :disabled="!isEditing || isPmoResponded">{{ strtoupper($permohonan->catatan ?? 'TIADA') }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 uppercase">Maklumat Projek</label>
                                <textarea name="maklumat" rows="3" class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2 uppercase border-2 border-gray-400"
                                        :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                        :disabled="!isEditing || isPmoResponded">{{ strtoupper($permohonan->maklumat) }}</textarea>
                            </div>

                            {{-- NEW: Status Projek --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase">Status Pelaksanaan Projek</label>
                                <input type="text"
                                    value="{{ strtoupper($permohonan->statusProjekInfo->nama_status ?? 'TIADA MAKLUMAT') }}"
                                    class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase"
                                    disabled>
                            </div>

                            {{-- NEW: Impak Projek --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase">Impak Projek</label>
                                <div class="mt-1">
                                    @forelse($permohonan->impak_projek_list ?? [] as $impak)
                                    <p class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                                :disabled="!isEditing || isPmoResponded">
                                        {{ $impak->keterangan_impak }}
                                    </p>
                                    @empty
                                        <p class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                                :disabled="!isEditing || isPmoResponded">  TIADA MAKLUMAT IMPAK</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- BAHAGIAN 2: DOKUMEN RUJUKAN --}}
                    <!-- <hr class="my-2"> -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Dokumen Rujukan Agensi</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">No Rujukan Surat/Dokumen</label>
                                        <input type="text" name="no_rujukan" value="{{ $permohonan->no_rujukan ?? 'TIADA' }}"
                                            class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2 uppercase border-2 border-gray-400"
                                            :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                            :disabled="!isEditing || isPmoResponded">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">Tarikh Surat/Dokumen</label>
                                        <input type="date" name="tarikh_surat" value="{{ $permohonan->tarikh_surat ? $permohonan->tarikh_surat->format('Y-m-d') : '' }}"
                                            class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2 uppercase border-2 border-gray-400"
                                            :class="{ 'bg-blue-100 border-0': !isEditing || isPmoResponded }"
                                            :disabled="!isEditing || isPmoResponded">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAHAGIAN 3: KATEGORI & PELAKSANAAN --}}
                    <!-- <hr class="my-8"> -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Kategori & Pelaksanaan</h3>
                                <div class="space-y-4">
                                    <div x-show="!isEditing || isPmoResponded">
                                        <div class="border rounded-md overflow-hidden shadow-sm">
                                            <table class="min-w-full">
                                                <thead class="bg-gray-100">
                                                    <tr>
                                                        <th class="p-2 w-4/12 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                                                        <th class="p-2 w-8/12 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kaedah Pelaksanaan</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    @if($permohonan->kategoriPermohonan)
                                                    <tr>
                                                        <td class="p-2 text-base text-gray-900 uppercase font-semibold">{{ $permohonan->kategoriPermohonan->kategori_permohonan }}</td>
                                                        <td class="p-2 text-base text-gray-500 uppercase font-semibold">{{ $permohonan->kaedahPelaksanaan->Kaedah_Plksnaan ?? 'TIADA' }}</td>
                                                    </tr>
                                                    @else
                                                    <tr>
                                                        <td colspan="2" class="p-2 text-base text-gray-500 text-center">Tiada kategori permohonan dipilih.</td>
                                                    </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div x-show="isEditing && !isPmoResponded" x-cloak class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Kategori Permohonan</label>
                                            <select name="kategori_permohonan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm font-semibold text-base">
                                                @foreach ($kategori_permohonan_options as $option)
                                                    <option value="{{ $option->id }}" @if ($option->id == $permohonan->kategori) selected @endif>
                                                        {{ strtoupper($option->kategori_permohonan) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Kaedah Pelaksanaan</label>
                                            <select name="kaedahp" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm font-semibold text-base">
                                                @foreach ($kaedah_pelaksanaan_options as $option)
                                                    <option value="{{ $option->ID_Kaedah }}" @if ($option->ID_Kaedah == $permohonan->ID_Kaedah) selected @endif>
                                                        {{ strtoupper($option->Kaedah_Plksnaan) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAHAGIAN 4: SKOP PERKHIDMATAN --}}
                        @if ($permohonan->assignments->count() > 0)
                        <div>
                            <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Senarai Personel Mengikut Skop</h3>
                            <div class="border rounded-md overflow-hidden shadow-sm">
                                <table class="min-w-full">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="p-3 w-3/12 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Skop</th>
                                            <th class="p-3 w-3/12 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Personel</th>
                                            <th class="p-3 w-3/12 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jawatan</th>
                                            <th class="p-3 w-3/12 text-left text-xs font-bold text-gray-500 tracking-wider">E-mel</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach ($permohonan->assignments as $assignment)
                                            <tr>
                                                <td class="p-3 text-sm text-gray-900 uppercase font-semibold">{{ optional($assignment->skop)->skop ?? 'N/A' }}</td>
                                                <td class="p-3 text-sm text-gray-900 uppercase font-semibold">{{ optional($assignment->personnel)->NamaPer ?? 'N/A' }}</td>
                                                <td class="p-3 text-sm text-gray-900 uppercase font-semibold">{{ optional($assignment->personnel)->JawatanPer ?? 'N/A' }}</td>
                                                <td class="p-3 text-sm text-blue-600 font-semibold">
                                                    @if(optional($assignment->personnel)->EmelPer)
                                                        {{ strtolower(optional($assignment->personnel)->EmelPer) }}@jdn.gov.my
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                    {{-- BAHAGIAN 5: FAIL LAMPIRAN AGENSI --}}
                    <!-- <hr class="my-8"> -->

                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Fail Lampiran Agensi</h3>
                                <div class="border rounded-md p-4 bg-gray-50">
                                    <ul id="file-list" class="list-disc list-inside space-y-1">
                                        @forelse ($permohonan->files as $file)
                                            <li id="file-item-{{ $file->id }}" class="mb-1 text-base">
                                                <a href="{{ asset('storage/permohonan_files/' . $file->encrypted_name) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                                    {{ $file->original_name }}
                                                </a>
                                            <button type="button" x-show="isEditing && !isPmoResponded" x-cloak
                                                    @click.prevent="deleteFile('{{ $file->id }}', '{{ route('agency.permohonan.file.destroy', $file->id) }}')"
                                                    class="ml-2 text-red-600 font-bold hover:text-red-800" title="Padam Fail">(&times;)</button>
                                            </li>
                                        @empty
                                            <li class="text-gray-500 text-sm">Tiada fail dilampirkan.</li>
                                        @endforelse
                                    </ul>

                                    <div x-show="isEditing && !isPmoResponded" class="mt-4 pt-4 border-t" x-cloak>
                                        <label class="block text-sm font-medium text-gray-700">Tambah Fail Baru (jika ada):</label>
                                        <input type="file" name="files[]" multiple class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAHAGIAN 6: PEGAWAI PIC AGENSI --}}
                    <!-- <hr class="my-8"> -->
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <div>
                                <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Pegawai Bertanggungjawab (Agensi)</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">Nama</label>

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ strtoupper($permohonan->name) }}"

                                            class="mt-1 block w-full text-sm text-gray-800 uppercase rounded-md px-3 py-2"

                                            :class="{
                                                /* NOT editing */
                                                'bg-blue-100 border-0 cursor-not-allowed': !isEditing,

                                                /* EDITING */
                                                'bg-white border-2 border-gray-800 shadow-sm': isEditing
                                            }"

                                            :disabled="!isEditing"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">Jawatan</label>
                                        <input
                                            type="text"
                                            name="jawatan"
                                            value="{{ strtoupper($permohonan->jawatan) }}"

                                            class="mt-1 block w-full text-sm text-gray-800 uppercase rounded-md px-3 py-2"

                                            :class="{
                                                'bg-blue-100 border-0 cursor-not-allowed': !isEditing,
                                                'bg-white border-2 border-gray-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-600': isEditing
                                            }"

                                            :disabled="!isEditing"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">No Tel</label>
                                        <input
                                            type="text"
                                            name="tel"
                                            value="{{ $permohonan->tel }}"

                                            class="mt-1 block w-full text-sm text-gray-800 uppercase rounded-md px-3 py-2"

                                            :class="{
                                                'bg-blue-100 border-0 cursor-not-allowed': !isEditing,
                                                'bg-white border-2 border-gray-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-600': isEditing
                                            }"

                                            :disabled="!isEditing"
                                        >
                                    </div>

                                   <div>
                                        <label class="block text-sm font-bold text-gray-700 uppercase">E-mel</label>
                                        <input
                                            type="email"
                                            name="email"
                                            value="{{ $permohonan->email }}"

                                            class="mt-1 block w-full text-sm text-gray-800 rounded-md px-3 py-2"

                                            :class="{
                                                'bg-blue-100 border-0 cursor-not-allowed': !isEditing,
                                                'bg-white border-2 border-gray-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-600': isEditing
                                            }"

                                            :disabled="!isEditing"
                                        >
                                    </div>


                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-bold text-gray-700 uppercase">Bahagian</label>
                                        <input
                                            type="text"
                                            name="bahagian"
                                            value="{{ strtoupper($permohonan->bahagian ?? 'TIADA') }}"

                                            class="mt-1 block w-full text-sm text-gray-800 uppercase rounded-md px-3 py-2"

                                            :class="{
                                                'bg-blue-100 border-0 cursor-not-allowed': !isEditing,
                                                'bg-white border-2 border-gray-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-600': isEditing
                                            }"

                                            :disabled="!isEditing"
                                        >
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAHAGIAN 7:  MAKLUM BALAS / SEJARAH TINDAKAN PMO --}}
                    <!-- <hr class="my-8"> -->
                    @if($isPmoResponded)
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                        <div class="p-4 space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-2 mb-4 uppercase text-gray-800">Maklum Balas / Sejarah Tindakan PMO</h3>
                            <div class="space-y-8">
                                @forelse($permohonan->statusHistory as $sejarah)
                                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 shadow-sm relative">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        {{-- Baris Pertama: Status & Tarikh --}}
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Status Permohonan</label>
                                            <div class="mt-1 px-4 py-3 bg-blue-50 text-indigo-900 border border-blue-200 rounded-md font-black text-base uppercase shadow-sm text-center">
                                                {{ $sejarah->status ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Tarikh & Masa Tindakan</label>
                                            <input type="text" value="{{ $sejarah->datetime ? \Carbon\Carbon::parse($sejarah->datetime)->format('d-m-Y h:i A') : 'Tiada Tarikh' }}" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" disabled>
                                        </div>

                                        {{-- Baris Kedua: Nama Pegawai & Emel/No Rujukan --}}
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Nama Pegawai Pengesah PMO</label>
                                            <input type="text" value="{{ strtoupper($sejarah->user ?? 'PENGGUNA TIDAK DIKENALI') }}" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase" disabled>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">E-mel Rasmi Pegawai</label>
                                            <input type="text"
                                                value="{{ $sejarah->pmoProfile->email ?? 'TIADA MAKLUMAT' }}"
                                                class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                                        </div>
                                                {{-- LOGIK SEMBUNYI: Sembunyikan No Rujukan jika status Perbincangan atau Dalam Semakan --}}
                                    @if(!in_array(strtoupper(trim($sejarah->status)), ['PERBINCANGAN', 'DALAM SEMAKAN', 'TIDAK PERLU PERBINCANGAN AWAL (TERUS SEMAKAN)']))
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">No Rujukan Surat</label>
                                            <input type="text" value="{{ $sejarah->no_ddms ?? 'Tiada Rujukan Dinyatakan' }}" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                                        </div>

                                        {{-- Tajuk Surat PMO (Satu Baris Penuh) --}}
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Tajuk Surat</label>
                                            <textarea rows="2" class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                                        </div>
                                    @endif
                                    </div>

                                    {{-- TARIKH KEPUTUSAN: Sembunyikan jika status PERBINCANGAN atau DALAM SEMAKAN --}}
                                    @if(!in_array(strtoupper($sejarah->status), ['PERBINCANGAN', 'DALAM SEMAKAN']))
                                    <div class="mt-6 p-3 bg-red-50 border border-red-100 rounded-lg">
                                        <label class="block text-xs font-black text-red-700 uppercase">Tarikh Keputusan</label>
                                        <div class="mt-1 text-lg font-black text-red-600">
                                            {{ $sejarah->tarikh_keputusan ? \Carbon\Carbon::parse($sejarah->tarikh_keputusan)->format('d/m/Y') : 'TIADA TARIKH' }}
                                        </div>
                                    </div>
                                    @endif

                                    <div class="mt-6">
                                        <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Catatan / Ulasan</label>
                                        <div class="mt-1 block w-full text-sm text-gray-800 bg-blue-100 border border-gray-100 rounded-md px-3 py-2 uppercase">
                                            {{ $sejarah->remark ?? 'TIADA CATATAN' }}
                                        </div>
                                    </div>

                                    {{-- Maklumat Mesyuarat (Hanya jika ada) --}}
                                    @if($sejarah->tarikh_mesyuarat || $sejarah->ulasan)
                                    <div class="mt-6 p-4 bg-blue-100 border-l-4 border-blue-500 rounded-r-lg shadow-inner">
                                        <h4 class="text-xs font-black text-blue-800 uppercase mb-3 flex items-center tracking-tighter">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            Rekod Mesyuarat / Perbincangan Teknikal
                                        </h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-[10px] text-blue-600 uppercase font-black tracking-widest">Tarikh Bersidang</p>
                                                <p class="text-sm font-bold text-gray-800">{{ $sejarah->tarikh_mesyuarat ? \Carbon\Carbon::parse($sejarah->tarikh_mesyuarat)->format('d/m/Y') : '-' }}</p>
                                            </div>
                                            <div class="md:col-span-2">
                                                <p class="text-[10px] text-blue-600 uppercase font-black tracking-widest">Ulasan Minit Ringkas</p>
                                                <p class="text-sm font-bold text-gray-800 uppercase leading-snug">{{ $sejarah->ulasan ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    {{-- Dokumen Semakan --}}
                                    @php
                                        $rawSemakan = $sejarah->getAttributes()['file_name'] ?? $sejarah->file_name;
                                        $filesSemakan = [];
                                        if (!empty($rawSemakan)) {
                                            if (is_string($rawSemakan)) {
                                                $decoded = json_decode($rawSemakan, true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) { $filesSemakan = $decoded; }
                                                else { $filesSemakan = [['path' => $rawSemakan, 'name' => $rawSemakan]]; }
                                            } elseif (is_array($rawSemakan)) { $filesSemakan = $rawSemakan; }
                                        }
                                    @endphp

                                    @if(!empty($filesSemakan))
                                    <div class="mt-6 border-t pt-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 underline">Lampiran Dokumen Semakan</label>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($filesSemakan as $file)
                                                @php
                                                    $path = is_array($file) ? ($file['path'] ?? null) : $file;
                                                    $name = is_array($file) ? ($file['name'] ?? 'Fail Semakan') : $file;
                                                @endphp
                                                <a href="{{ asset('storage/pmo_files/semakan/' . $path) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition-colors text-xs font-bold uppercase shadow-sm">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    {{ $name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    {{-- Dokumen Keputusan --}}
                                    @php
                                        $rawKeputusan = $sejarah->getAttributes()['nama_fail2'] ?? $sejarah->nama_fail2;
                                        $filesKeputusan = [];
                                        if (!empty($rawKeputusan)) {
                                            if (is_string($rawKeputusan)) {
                                                $decoded = json_decode($rawKeputusan, true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) { $filesKeputusan = $decoded; }
                                                else { $filesKeputusan = [['path' => $rawKeputusan, 'name' => $rawKeputusan]]; }
                                            } elseif (is_array($rawKeputusan)) { $filesKeputusan = $rawKeputusan; }
                                        }
                                    @endphp

                                    @if(!empty($filesKeputusan))
                                    <div class="mt-4 border-t pt-4">
                                        <label class="block text-sm font-bold text-gray-500 uppercase mb-2 underline">Lampiran Surat Keputusan Rasmi</label>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($filesKeputusan as $file)
                                                @php
                                                    $path = is_array($file) ? ($file['path'] ?? null) : $file;
                                                    $name = is_array($file) ? ($file['name'] ?? 'Surat Keputusan') : $file;
                                                @endphp
                                                <a href="{{ asset('storage/pmo_files/keputusan/' . $path) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition-colors text-xs font-bold uppercase shadow-sm">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @empty
                                    <div class="p-10 text-center border-2 border-dashed rounded-lg bg-gray-50 text-gray-400 font-bold uppercase">Tiada rekod maklum balas daripada PMO ditemui buat masa ini.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- BUTANG KAWALAN --}}
                    <div class="flex justify-center items-center pt-10 border-t space-x-6">
                        <a href="{{ url()->previous() }}" class="inline-flex items-center px-6 py-3 bg-gray-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-700 shadow-md transition-all active:scale-95">
                            Kembali
                        </a>

                        <button type="button" x-show="isEditing" @click="isEditing = false; $refs.editForm.reset()" x-cloak
                                class="inline-flex items-center px-6 py-3 bg-white border-2 border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 shadow-sm transition-all">
                            Batal
                        </button>

                        <button type="button" x-show="!isEditing" @click="isEditing = true" x-cloak
                                class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition-all active:scale-95">
                            Kemaskini Permohonan
                        </button>

                        <button type="submit" x-show="isEditing" x-cloak
                                class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-lg transition-all active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
        <!-- </div> -->
    </form>
<!-- </div> -->
@endsection