{{-- FILE: resources/views/permohonan/create.blade.php --}}
@extends('layouts.sidebar-agensi')
@section('header-title', 'PERMOHONAN BARU')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Menyelaraskan rupa Select2 dengan Tailwind */
    .select2-container--default .select2-selection--single {
        border-color: #D1D5DB !important;
        height: 42px !important;
        padding: 6px !important;
        border-radius: 0.5rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }
</style>

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Mesej Berjaya --}}
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm mb-6 flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <div>
                    <strong class="font-bold">Berjaya!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Paparan Ralat Pengesahan --}}
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r shadow-sm mb-6" role="alert">
            <div class="flex items-center mb-2">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <strong class="font-bold">Sila betulkan ralat berikut:</strong>
            </div>
            <ul class="list-disc list-inside text-sm ml-7">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="permohonanForm" action="{{ route('agency.permohonan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-6">
            
            {{-- Bahagian 1: Maklumat Projek & Agensi --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center">
                                <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800 uppercase">Maklumat Projek & Agensi</h3>
                                </div>

                                <div class="p-6 space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-blue-50 p-4 rounded-lg border border-blue-100">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kementerian</label>
                                            <div class="font-bold text-gray-900 uppercase">{{ Auth::user()->kementerian ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Agensi</label>
                                            <div class="font-bold text-gray-900 uppercase">{{ Auth::user()->agensi ?? '-' }}</div>
                                        </div>

                                    <div>
                                        <label for="tarikh_mohon" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tarikh Permohonan</label>
                                        <input type="date" id="tarikh_mohon" name="tarikh_mohon" value="{{ date('Y-m-d') }}" 
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 border-indigo-300 text-sm font-bold text-gray-900 uppercase">
                                    </div>
                                </div>

                                <div x-data="projectHandler()">
                                    <!-- <div class="mb-4">
                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="checkbox" x-model="isAgency" @change="loadProjects()" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 h-5 w-5">
                                            <span class="ml-3 text-sm font-medium text-gray-700">Adakah Projek ini berkaitan dengan agensi anda?</span>
                                        </label>
                                    </div> -->
                                <div x-data="{ isLainLain: '{{ old('prj') }}' === 'LAIN-LAIN' }">
                                <div class="grid grid-cols-1 gap-6">
                                <div class="relative">
                                    <label for="prj" class="block text-sm font-bold text-gray-700 mb-1 uppercase">Nama Projek <span class="text-red-500">*</span><p class="text-xs text-gray-700 mt-1 font-bold">[Jika tiada projek dalam senarai, sila pilih PROJEK BARU]</p></label>
                                    <div class="relative">
                                        {{-- Carian manual dibuang, Select2 akan uruskan --}}
                                        <select name="prj" id="prj" @change="isLainLain = ($event.target.value === 'LAIN-LAIN')" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase select2-enable" required>
                                            <option value="">-- SILA PILIH PROJEK --</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->IDPrj }}" {{ old('prj') == $project->IDPrj ? 'selected' : '' }}>
                                                    {{ $project->Prj_Nama }}
                                                </option>
                                            @endforeach
                                            <option value="LAIN-LAIN" {{ old('prj') == 'LAIN-LAIN' ? 'selected' : '' }}>PROJEK BARU</option>
                                        </select>
                                </div>
                            </div>

                            <div x-show="isLainLain" x-transition x-cloak class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <label for="prjkbaru" class="block text-sm font-bold text-gray-800 mb-1 uppercase">Sila Nyatakan Nama Projek Baru</label>
                                <textarea id="prjkbaru" name="prjkbaru" rows="2" class="mt-2 block w-full rounded-lg
                                    border-2 border-gray-400
                                    bg-gray-50
                                    px-4 py-3
                                    text-sm font-semibold text-gray-900 uppercase
                                    shadow-sm
                                    focus:outline-none
                                    focus:border-indigo-600
                                    focus:ring-2 focus:ring-indigo-200">{{ old('prjkbaru') }}</textarea>
                            </div>
                            </div>
                            </div>

                                <script>
                                function projectHandler() {
                                    return {
                                        isAgency: true, 
                                        isLainLain: '{{ old('prj') }}' === 'LAIN-LAIN',
                                        selectedProject: '{{ old('prj', '') }}',
                                        search: '',
                                        projects: @json($projects),
                                        init() { if(this.isAgency) this.loadProjects(); this.checkLainLain(); },
                                        checkLainLain() { this.isLainLain = this.selectedProject === 'LAIN-LAIN'; },
                                        get filteredProjects() {
                                            if (this.search === '') return this.projects;
                                            return this.projects.filter(p => p.Prj_Nama.toLowerCase().includes(this.search.toLowerCase()));
                                        },
                                        loadProjects() {
                                            const kementerian = "{{ Auth::user()->kementerian }}";
                                            const agensi = this.isAgency ? "{{ Auth::user()->agensi }}" : null;
                                            fetch("{{ route('agency.permohonan.fetchProjects') }}", {
                                                method: "POST",
                                                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                                                body: JSON.stringify({ kementerian, agensi })
                                            })
                                            .then(res => res.json())
                                            .then(data => { this.projects = data; })
                                            .catch(err => console.error(err));
                                        }
                                    }
                                }
                                </script>
                            </div>

                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="tajuk" class="block text-sm font-bold text-gray-700 mb-1 uppercase">Tajuk Permohonan <span class="text-red-500">*</span><p class="text-xs text-gray-700 mt-1 font-bold">[RUJUK SURAT PERMOHONAN]</p></label>
                                    <input type="text" name="tajuk" id="tajuk" value="{{ old('tajuk') }}" class="mt-2 block w-full rounded-lg
                                        border-2 border-gray-400
                                        bg-gray-50
                                        px-4 py-3
                                        text-sm font-semibold text-gray-900 uppercase
                                        shadow-sm
                                        focus:outline-none
                                        focus:border-indigo-600
                                        focus:ring-2 focus:ring-indigo-200" required>
                                </div>
                                <div>
                                    <label for="catatan" class="block text-sm font-bold text-gray-700 mb-1 uppercase">Keterangan Permohonan</label>
                                    <textarea name="catatan" id="catatan" rows="3" class="mt-2 block w-full rounded-lg
                                        border-2 border-gray-400
                                        bg-gray-50
                                        px-4 py-3
                                        text-sm font-semibold text-gray-900 uppercase
                                        shadow-sm
                                        focus:outline-none
                                        focus:border-indigo-600
                                        focus:ring-2 focus:ring-indigo-200">{{ old('catatan') }}</textarea>
                                </div>
                                <div>
                                    <label for="maklumat" class="block text-sm font-bold text-gray-700 mb-1 uppercase">Maklumat Projek <span class="text-red-500">*</span><p class="text-xs text-gray-700 mt-1 font-bold">[objektif | skop projek]</p></label>
                                    <textarea name="maklumat" id="maklumat" rows="5" class="mt-2 block w-full rounded-lg
                                        border-2 border-gray-400
                                        bg-gray-50
                                        px-4 py-3
                                        text-sm font-semibold text-gray-900 uppercase
                                        shadow-sm
                                        focus:outline-none
                                        focus:border-indigo-600
                                        focus:ring-2 focus:ring-indigo-200" required>{{ old('maklumat') }}</textarea>
                                </div>
                            </div>

                            
                            {{-- Status Projek --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-800 uppercase" for="status_projek">Status Projek <span class="text-red-500">*</span></label>
                                <select name="status_projek" id="status_projek" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase select2-enable" required>
                                    <option value="">-- SILA PILIH STATUS PROJEK --</option>
                                    @foreach($listStatus as $status)
                                        <option value="{{ $status->id }}" {{ old('status_projek') == $status->id ? 'selected' : '' }}>
                                            {{ strtoupper($status->nama_status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Impak Projek --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-800 uppercase">Impak Projek <span class="text-red-500">*</span>
                                <p class="text-xs text-gray-700 mt-1 font-bold uppercase">[Tandakan ( / ) pada impak yang berkaitan]</p></label>
                                </label>
                                <table class="min-w-full">
                                    @foreach($listImpak as $impak)
                                    <tr>
                                        <td class="p-2 w-12 text-center">
                                            {{-- Pastikan nama adalah 'impak[]' --}}
                                            <input type="checkbox" name="impak[]" value="{{ $impak->id }}" 
                                                {{ (is_array(old('impak')) && in_array($impak->id, old('impak'))) ? 'checked' : '' }}
                                                class="h-5 w-5 text-indigo-600 border-gray-800 rounded">
                                        </td>
                                        <td class="p-2 text-sm text-gray-900 uppercase font-medium justified-text">
                                            {{ strtoupper($impak->keterangan_impak) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
            </div>
            </div>
            </div>
            <hr class="my-8">
            {{-- Bahagian 2: Perincian Teknikal --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center">
                    <div class="bg-green-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 uppercase">Perincian Teknikal</h3>
                </div>

                <div class="p-6 space-y-8">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3 uppercase">Kategori Perundingan <span class="text-red-500">*</span></label>
                        <div class="overflow-hidden border border-gray-200 rounded-lg shadow-sm">
                            <table class="min-w-full">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col" class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-16">Pilih</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-500">
                                    @foreach($kategori_permohonan as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-4 px-4 text-center">
                                            <input type="radio" name="kategori_permohonan_id" value="{{ $item->id }}" 
                                                data-nama="{{ strtoupper(trim($item->kategori_permohonan)) }}"
                                                {{ old('kategori_permohonan_id') == $item->id ? 'checked' : '' }}
                                                class="kategori-radio h-4 w-4 text-indigo-600 focus:ring-indigo-500" required>
                                        </td>
                                        <td class="px-4 py-4 text-base font-bold text-gray-800 uppercase">{{ $item->kategori_permohonan }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                  {{-- Bahagian Dropdown Kaedah Pelaksanaan --}}
                <div id="kaedahPelaksanaanSection">
                    <label for="kaedahp" class="block text-sm font-bold text-gray-700 mb-2 uppercase">Kaedah Pelaksanaan</label>
                    <select name="kaedahp" id="kaedahp" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase select2-unable">
                        <option value="">-- SILA PILIH KAEDAH PELAKSANAAN --</option>
                        @foreach($kaedah_pelaksanaan as $kaedah)
                            <option value="{{ $kaedah->ID_Kaedah }}" {{ old('kaedahp') == $kaedah->ID_Kaedah ? 'selected' : '' }}>
                                {{ $kaedah->Kaedah_Plksnaan }}
                            </option>
                        @endforeach
                        {{-- TAMBAH PILIHAN INI --}}
                        <option value="LAIN-LAIN" {{ old('kaedahp') == 'LAIN-LAIN' ? 'selected' : '' }}>LAIN-LAIN</option>
                    </select>
                </div>

                {{-- TAMBAH RUANGAN INPUT BARU INI --}}
                <div id="kaedahBaruInput" class="mt-4" style="display: none;">
                    <label for="kaedahp_baru" class="block text-sm font-bold text-red-700 mb-1 uppercase">Sila Nyatakan Kaedah Pelaksanaan Baru</label>
                    <textarea id="kaedahp_baru" name="kaedahp_baru" rows="2" 
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 border-red-300 text-base uppercase">{{ old('kaedahp_baru') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">* Kaedah ini akan didaftarkan ke dalam sistem secara automatik.</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3 uppercase">Bidang Perundingan <span class="text-red-500">*</span></label>
                    <div class="overflow-hidden rounded-lg border border-gray-500">
                        <table class="min-w-full">
                            <thead class="bg-gray-300">
                                <tr>
                                    <th class="p-2 w-1/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Pilih</th>
                                    <th class="p-2 w-1/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Skop</th>
                                    <th class="p-2 w-1/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Keterangan Skop</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-500">
                                @foreach($kategori_perkhidmatan as $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="p-2 text-center">
                                        <input type="checkbox" name="bidang[]" value="{{ $item->id }}" 
                                            {{ (is_array(old('bidang')) && in_array($item->id, old('bidang'))) ? 'checked' : '' }}
                                            class="h-5 w-5 text-indigo-600 border-gray-800 rounded">
                                    </td>
                                    <td class="p-2 text-sm text-gray-900 uppercase font-bold">{{ $item->skop }}</td>
                                    <td class="p-2 text-sm text-gray-900 uppercase font-bold">{{ $item->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
            <hr class="my-8">
            {{-- Bahagian 3: PIC & Lampiran --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center">
                    <div class="bg-orange-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 uppercase">Maklumat Pegawai & Dokumen</h3>
                </div>

                <div class="p-6 space-y-8">
                    <div x-data="fileUploadHandler()">
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-5">
                            <label class="block text-sm font-bold text-gray-800 mb-2 uppercase">Muat Naik Surat/Dokumen Sokongan</label>
                             <p class="text-xs text-blue-600 mb-4 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                             Format: PDF/JPG/PNG. Maksimum 10MB per fail.
                            </p><div class="flex items-center space-x-3">
                                <button type="button" @click="$refs.fileInput.click()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-bold rounded-md text-gray-700 bg-white hover:bg-gray-50 uppercase">Pilih Fail</button>
                                <input x-ref="fileInput" id="files" name="files[]" type="file" class="hidden" @change="handleFileSelect" multiple>
                            </div>
                            <div x-show="files.length > 0" x-cloak class="mt-4">
                                <ul class="border border-gray-200 rounded-md divide-y divide-gray-200 bg-white">
                                    <template x-for="(file, index) in files" :key="index">
                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm font-medium">
                                            <span x-text="file.name"></span>
                                            <button type="button" @click="removeFile(index)" class="text-red-600 font-black uppercase text-xs">Hapus</button>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="no_rujukan" class="block text-sm font-bold mb-1 uppercase">No Rujukan Surat/Dokumen</label>
                            <input type="text" name="no_rujukan" id="no_rujukan" value="{{ old('no_rujukan') }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="tarikh_surat" class="block text-sm font-bold mb-1 uppercase">Tarikh Surat/Dokumen</label>
                            <input type="date" name="tarikh_surat" id="tarikh_surat" value="{{ old('tarikh_surat') }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="block text-sm font-bold mb-1 uppercase">Maklumat Pegawai Bertanggungjawab (PIC)</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="pic_name" class="block text-sm font-bold mb-1 uppercase">Nama Penuh <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_name" id="pic_name" value="{{ old('pic_name', Auth::user()->name ?? Auth::user()->nama_penuh) }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="pic_jawatan" class="block text-sm font-bold mb-1 uppercase">Jawatan <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_jawatan" id="pic_jawatan" value="{{ old('pic_jawatan', Auth::user()->jawatan) }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="pic_bahagian" class="block text-sm font-bold mb-1 uppercase">Bahagian <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_bahagian" id="pic_bahagian" value="{{ old('pic_bahagian', Auth::user()->bahagian ?? 'BAHAGIAN TEKNOLOGI MAKLUMAT') }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                            <div>
                                <label for="pic_notel" class="block text-sm font-bold mb-1 uppercase">No Telefon <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_notel" id="pic_notel" value="{{ old('pic_notel', Auth::user()->tel ?? Auth::user()->notel) }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                            <div>
                                <label for="pic_email" class="block text-sm font-bold mb-1 uppercase">E-mel <span class="text-red-500">*</span></label>
                                <input type="email" name="pic_email" id="pic_email" value="{{ old('pic_email', Auth::user()->email) }}" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t">
                <button type="reset" class="inline-flex justify-center py-2.5 px-6 border border-gray-300 shadow-sm text-sm font-black rounded-md text-gray-700 bg-white hover:bg-gray-100 uppercase tracking-widest transition-all">Set Semula</button>
                <button type="submit" class="inline-flex justify-center py-2.5 px-8 border border-transparent shadow-lg text-sm font-black rounded-md text-white bg-indigo-600 hover:bg-indigo-700 uppercase tracking-widest transition-all transform active:scale-95">Hantar Permohonan</button>
            </div>
        </div>
    </form>
</div>

{{-- JAVASCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {

        $('#prj').select2({
            placeholder: "-- SILA PILIH PROJEK --",
            allowClear: true,
            width: '100%'
        });

        // Event listener apabila pilihan Select2 berubah
        $('#prj').on('select2:select', function (e) {
            // Trigger perubahan pada Alpine.js jika perlu
            let data = e.params.data;
            if(data.id === 'LAIN-LAIN') {
                // Skrip manual jika x-data sukar dikesan
                document.getElementById('prjkbaru').closest('[x-show]').style.display = 'block';
            } else {
                document.getElementById('prjkbaru').closest('[x-show]').style.display = 'none';
            }
        });
        $('.kategori-radio').on('change', function() {
            let kategoriNama = $(this).data('nama');
            if (kategoriNama === "KHIDMAT RUNDING") {
                $('#kaedahPelaksanaanSection').slideUp();
                $('#kaedahp').val(''); // Kosongkan nilai jika disembunyi
            } else {
                $('#kaedahPelaksanaanSection').slideDown();
            }
        });
        $('.kategori-radio:checked').trigger('change');

        function toggleKaedahBaru() {
        if ($('#kaedahp').val() === 'LAIN-LAIN') {
            $('#kaedahBaruInput').slideDown();
            $('#kaedahp_baru').attr('required', 'required');
        } else {
            $('#kaedahBaruInput').slideUp();
            $('#kaedahp_baru').removeAttr('required');
        }
    }

    // Jalankan semasa tukar pilihan
    $('#kaedahp').on('change', function() {
        toggleKaedahBaru();
    });

    // Jalankan semasa page load (untuk handle 'old' input)
    toggleKaedahBaru();
    });

    function fileUploadHandler() {
        return {
            files: [],
            handleFileSelect(event) {
                const selectedFiles = Array.from(event.target.files);
                selectedFiles.forEach(file => {
                    if (!this.files.some(existingFile => existingFile.name === file.name)) {
                        this.files.push(file);
                    }
                });
                this.updateFileInput();
            },
            removeFile(index) {
                this.files.splice(index, 1);
                this.updateFileInput();
            },
            updateFileInput() {
                const dataTransfer = new DataTransfer();
                this.files.forEach(file => dataTransfer.items.add(file));
                this.$refs.fileInput.files = dataTransfer.files;
            }
        }


    }
</script>
@endsection