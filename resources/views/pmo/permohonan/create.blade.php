@extends('layouts.sidebar-pmo')

@section('header-title', 'PERMOHONAN BARU')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* 1. Target standard Inputs, Textareas, and Selects */
    input[type="text"],
    input[type="email"],
    input[type="date"],
    textarea,
    select {
        border: 2px solid #000000 !important; /* Bold Black Border */
        border-radius: 6px !important;
        padding: 8px !important;
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    /* 2. Target Select2 (This is usually what stays 'blurry' or light) */
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 2px solid #000000 !important; /* Forces Select2 to match */
        height: 42px !important;
        border-radius: 6px !important;
    }

    /* 3. Improve visibility of the checkbox borders */
    input[type="checkbox"] {
        border: 2px solid #000000 !important;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    /* 4. Highlight borders when user clicks on the field */
    input:focus, textarea:focus, select:focus,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #4f46e5 !important; /* Change to Indigo/Blue on focus */
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2) !important;
        outline: none !important;
    }

    /* Fix Select2 text alignment with the new height */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px !important;
        font-weight: bold !important;
        text-transform: uppercase;
    }
</style>
@endpush

@section('content')
<!-- <div class="bg-white rounded-lg shadow-md p-6 border-visible"> -->

    @if ($errors->any())
        <div class="bg-red-100 border-2 border-red-600 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold uppercase">Sila betulkan ralat berikut:</strong>
            <ul class="mt-3 list-disc list-inside text-sm uppercase">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="myForm" action="{{ route('pmo.permohonan.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
        @csrf

        {{-- Section 1: Kementerian & Agensi --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <!-- KEMENTERIAN -->
            <div class="p-4 space-y-4">
                <label for="kementerian" class="block text-sm font-bold text-gray-600 uppercase">Kementerian <span class="text-red-500">*</span></label>
                <select id="kementerian" name="kementerian" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase" required>
                    <option value="">-- SILA PILIH KEMENTERIAN--</option>
                    @foreach($kementerianList as $kem)
                        <option value="{{ $kem->kod_kem }}" {{ old('kementerian') == $kem->kod_kem ? 'selected' : '' }}>
                            {{ strtoupper($kem->nama_kem) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <!-- AGENSI -->
            <div class="p-4 space-y-4">
                <label for="agensi" class="block text-sm font-bold text-gray-600 uppercase">Agensi</label>
                <select id="agensi" name="agensi" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase" disabled>
                    <option value="">-- SILA PILIH AGENSI--</option>
                </select>
            </div>
            <!-- TARIKH PEROMOHONAN -->
            <div class="p-4 space-y-4">
                <label class="block text-sm font-bold text-gray-600 uppercase">Tarikh Permohonan</label>
                <div class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase">{{ date('d/m/Y') }}</div>
                <input type="hidden" name="tarikh_mohon" value="{{ date('Y-m-d') }}">
            </div>
        </div>

        {{-- Section 2: Maklumat Permohonan --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <!-- NAMA PROJEK -->
            <div class="p-4 space-y-4">
                <label for="prj" class="block text-sm font-bold text-gray-600 uppercase">NAMA PROJEK <span class="text-red-500">*</span>
                <p class="text-xs text-gray-700 mt-1 font-bold">[JIKA TIADA PROJEK DALAM SENARAI, SILA PILIH PROJEK BAHARU]</p></label>
                <select name="prj" id="prj" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase" required disabled>
                    <option value="">-- SILA PILIH KEMENTERIAN DAHULU --</option>
                </select>
            </div>
            <!-- NAMA PROJEK BAHARU -->
            <div id="lainLainInput" style="display: none;" class="p-4 space-y-4">
                <label for="prjkbaru" class="block text-sm font-bold text-gray-600 uppercase">Sila Nyatakan Nama Projek Baharu</label>
                <textarea id="prjkbaru" name="prjkbaru" rows="2"  class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('prjkbaru') }}</textarea>
            </div>
            <!-- TAJUK PERMOHONAN -->
            <div class="p-4 space-y-4">
                <label for="tajuk" class="block text-sm font-bold text-gray-600 uppercase">Tajuk Permohonan<span class="text-red-500">*</span><p class="text-xs text-gray-700 mt-1 font-bold">[RUJUK SURAT PERMOHONAN]</p></label>
                <textarea name="tajuk" id="tajuk" rows="2"  class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>{{ old('tajuk') }}</textarea>
            </div>
            <!-- KETERANGAN PERMOHONAN -->
            <div class="p-4 space-y-4">
                <label for="catatan" class="block text-sm font-bold text-gray-600 uppercase">Keterangan Permohonan</label>
                <textarea name="catatan" id="catatan" rows="5" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('catatan') }}</textarea>
            </div>
            <!-- MAKLUMAT PROJEK -->
            <div class="p-4 space-y-4">
                <label for="maklumat" class="block text-sm font-bold text-gray-600 uppercase">Maklumat Projek <span class="text-red-500">*</span><p class="text-xs text-gray-700 mt-1 font-bold">[OBJEKTIF | SKOP PROJEK]</p></label>
                <textarea name="maklumat" id="maklumat" rows="5" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>{{ old('maklumat') }}</textarea>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <!-- STATUS PROJEK -->
            <div class="p-4 space-y-4">
                <label class="block text-sm font-bold text-gray-600 uppercase" for="status_projek">Status Projek <span class="text-red-500">*</span></label>
                <select name="status_projek" id="status_projek" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase" required>
                    <option value="">-- SILA PILIH STATUS PROJEK --</option>
                    @foreach($listStatus as $status)
                        <option value="{{ $status->id }}" {{ old('status_projek') == $status->id ? 'selected' : '' }}>
                            {{ strtoupper($status->nama_status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- IMPAK PROJEK -->
            <div class="p-4 space-y-4">
                <label class="block text-sm font-bold text-gray-600 uppercase">Impak Projek <span class="text-red-500">*</span>
                <p class="text-xs text-gray-700 mt-1 font-bold uppercase">[Tandakan ( / ) pada impak yang berkaitan]</p></label>
                </label>
                <table class="min-w-full">
                    @foreach($listImpak as $impak)
                    <tr>
                        <td class="p-2 w-12 text-center">
                            <input type="checkbox" name="impak[]" value="{{ $impak->id }}" class="h-5 w-5 text-indigo-600 border-gray-800 rounded">
                        </td>
                        <td class="p-2 text-sm text-gray-900 uppercase font-medium justified-text">
                            {{ strtoupper($impak->keterangan_impak) }}
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
        
        <!-- <hr class="my-8"> -->

        {{-- Section 3: Kategori Permohonan --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                <label class="block text-sm font-bold text-gray-600 mb-2 uppercase">Sila Pilih Kategori Perundingan <span class="text-red-500">*</span></label>
                <div class="overflow-hidden rounded-lg border border-gray-500">
                    <table class="min-w-full">
                        <thead class="bg-gray-300">
                            <tr>
                                <th class="p-2 w-1/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Pilih</th>
                                <th class="p-2 w-4/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Kategori</th>
                                <th class="p-2 w-7/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Kaedah Pelaksanaan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-500">
                            @foreach($kategori_permohonan as $item)
                            <tr>
                                <td class="p-2 text-center">
                                    <input type="radio" name="kategori" value="{{ $item->id }}" 
                                        data-nama="{{ strtoupper(trim($item->kategori_permohonan)) }}"
                                        class="kategori-radio h-5 w-5 text-indigo-600 border-gray-800" 
                                        {{ old('kategori') == $item->id ? 'checked' : '' }}>
                                </td>
                                <td class="p-2 text-sm text-gray-900 uppercase font-bold">{{ strtoupper($item->kategori_permohonan) }}</td>
                                <td class="p-2 text-sm text-gray-800 uppercase font-bold">
                                    <ul class="list-disc list-inside">
                                        @foreach(explode(';', $item->kaedah_pelaksanaan) as $kaedah)
                                            @if(trim($kaedah))
                                                <li>{{ strtoupper(trim($kaedah)) }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <span id="kategoriError" class="error mt-2 text-sm text-red-600 uppercase font-bold" style="display: none;">Sila Pilih Kategori Permohonan</span>
            </div>
            {{-- Section 3: Kategori Permohonan (Kaedah Pelaksanaan) --}}
            <div id="kaedahPelaksanaanSection" class="p-4 space-y-4">
                <label for="kaedahp" class="block text-sm font-medium text-gray-600 uppercase">Kaedah Pelaksanaan</label>
                <select name="kaedahp" id="kaedahp" class="mt-1 block w-full rounded-md border border-gray-500 bg-white px-3 py-2 text-sm text-gray-900
                                    shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 uppercase">
                    <option value="">-- SILA PILIH KAEDAH PELAKSANAAN --</option>
                    @foreach($kaedah_pelaksanaan as $kaedah)
                        <option value="{{ $kaedah->ID_Kaedah }}" {{ old('kaedahp') == $kaedah->ID_Kaedah ? 'selected' : '' }}>
                            {{ strtoupper($kaedah->Kaedah_Plksnaan) }}
                        </option>
                    @endforeach
                    {{-- Add this option --}}
                    <option value="LAIN-LAIN" {{ old('kaedahp') == 'LAIN-LAIN' ? 'selected' : '' }}>LAIN-LAIN</option>
                </select>
            </div>

            {{-- Add this new Input Text section --}}
            <div id="kaedahBaruInput" class="mt-4 p-4 border-2 border-black rounded" style="display: none;">
                <label for="kaedahp_baru" class="block text-sm font-medium text-gray-900 mb-1 uppercase">Sila Nyatakan Kaedah Pelaksanaan Baru <p class="text-xs text-gray-600 mt-1 font-medium">[KAEDAH INI AKAN DIDAFTARKAN KE DALAM SISTEM]</p></label>
                <textarea id="kaedahp_baru" name="kaedahp_baru" rows="2" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2
                                        text-sm text-gray-900 shadow-sm uppercase
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('kaedahp_baru') }}</textarea>
            </div>
        </div>

        <!-- <hr class="my-8"> -->

        {{-- Section 4: Kategori Perkhidmatan --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">
            <div class="p-4 space-y-4">
                <label class="block text-sm font-bold text-gray-600 mb-2 uppercase">Sila Pilih Bidang Perundingan <span class="text-red-500">*</span></label>
                <div class="overflow-hidden rounded-lg border border-gray-500">
                    <table class="min-w-full" id="perkhidmatanTable">
                        <thead class="bg-gray-300">
                            <tr>
                                <th class="p-2 w-1/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Pilih</th>
                                <th class="p-2 w-4/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Skop</th>
                                <th class="p-2 w-7/12 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-500">
                            @php $oldBidang = old('bidang', []); @endphp
                            @foreach($kategori_perkhidmatan as $item)
                            <tr>
                                <td class="p-2 text-center">
                                    <input type="checkbox" name="bidang[]" value="{{ $item->id }}" 
                                    class="bidang-checkbox h-5 w-5 text-indigo-600 border-gray-800 rounded" 
                                    {{ in_array($item->id, $oldBidang) ? 'checked' : '' }}>
                                </td>
                                <td class="p-2 text-sm text-gray-900 uppercase font-bold">{{ strtoupper($item->skop) }}</td>
                                <td class="p-2 text-sm text-gray-800 uppercase font-bold">{{ strtoupper($item->keterangan) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <span id="catalogError" class="error mt-2 text-sm text-red-600 uppercase font-bold" style="display: none;">Sila Pilih Bidang Perundingan</span>
            </div>
        </div>
        
        <!-- <hr class="my-8"> -->

        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-8">

            <!-- HEADER -->
            <div class="p-6">
                <h3 class="text-sm font-bold text-gray-600 uppercase">
                    Pegawai Bertanggungjawab (Agensi) & Dokumen Sokongan
                </h3>
            </div>

            <!-- CONTENT -->
            <div class="p-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <!-- MAKLUMAT PIC -->
                    <div class="p-4 space-y-4">
                        <label class="block text-sm font-bold text-gray-600 uppercase">
                            Maklumat Pegawai (PIC) <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name" placeholder="Nama Pegawai"
                            class="w-full uppercase p-3" required
                            value="{{ old('name') }}">

                        <input type="text" name="jawatan" placeholder="Jawatan"
                            class="w-full uppercase p-3" required
                            value="{{ old('jawatan') }}">

                        <input type="email" name="email" placeholder="Alamat Emel"
                            class="w-full p-3" required
                            value="{{ old('email') }}">

                        <input type="text" name="notel" placeholder="No. Telefon"
                            class="w-full uppercase p-3" required
                            value="{{ old('notel') }}">

                        <input type="text" name="bahagian" placeholder="Bahagian / Unit"
                            class="w-full uppercase p-3" required
                            value="{{ old('bahagian') }}">
                    </div>

                    <!-- DOKUMEN SOKONGAN -->
                    <div class="space-y-6">

                        <!-- UPLOAD FAIL -->
                        <div x-data="fileUploadHandler()"
                            class="p-4 bg-blue-50 border-2 border-black rounded-lg">

                            <label class="block text-sm font-medium text-blue-900 mb-3 uppercase">
                                Muat Naik Surat / Dokumen Sokongan
                            </label>

                            <!-- INPUT FAIL (HIDDEN) -->
                            <input x-ref="fileInput"
                                id="files"
                                name="files[]"
                                type="file"
                                class="hidden"
                                multiple
                                @change="handleFileSelect">

                            <!-- BUTTON -->
                            <button type="button"
                                @click="$refs.fileInput.click()"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md font-black
                                    hover:bg-blue-700 shadow-md uppercase transition-all
                                    border-2 border-black">
                                Pilih Fail
                            </button>

                            <!-- SENARAI FAIL -->
                            <ul class="mt-4 space-y-2">
                                <template x-for="(file, index) in files" :key="index">
                                    <li class="flex items-center justify-between text-xs font-bold
                                            bg-white p-2 border-2 border-black rounded uppercase">
                                        <span x-text="file.name" class="truncate mr-2"></span>
                                        <button type="button"
                                            @click="removeFile(index)"
                                            class="text-red-600 hover:text-red-800 font-black">
                                            Hapus
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <!-- NO RUJUKAN & TARIKH -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase mb-1">
                                    No Rujukan
                                </label>
                                <input type="text" name="no_rujukan"
                                    class="w-full uppercase p-2"
                                    value="{{ old('no_rujukan') }}">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase mb-1">
                                    Tarikh Surat
                                </label>
                                <input type="date" name="tarikh_surat"
                                    class="w-full p-2"
                                    value="{{ old('tarikh_surat') }}">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- NOTIFICATION -->
            <div class="bg-indigo-50 border-indigo-300 p-6">
                <div class="flex items-start">
                    <input id="notify_pic"
                        name="notify_pic"
                        type="checkbox"
                        value="1"
                        class="h-6 w-6 text-indigo-600 border-gray-800 rounded"
                        {{ old('notify_pic') ? 'checked' : '' }}>

                    <div class="ml-3 text-sm">
                        <label for="notify_pic"
                            class="font-medium text-indigo-900 uppercase">
                            Hantar Notifikasi E-mel kepada PIC Agensi?
                        </label>
                        <p class="text-indigo-800 uppercase font-bold">
                            Jika ditanda, sistem akan menghantar makluman permohonan baru
                            kepada e-mel PIC yang dinyatakan di atas.
                        </p>
                    </div>
                </div>
            </div>

            <!-- SUBMIT -->
           <div class="flex justify-end pt-4 mt-4 mb-6 border-t-2">
                <button type="submit"
                    class="inline-flex justify-center py-3 px-10 border-2 border-gray-900
                        shadow-lg text-md font-black rounded-md text-white
                        bg-indigo-700 hover:bg-indigo-900 uppercase tracking-widest mr-2">
                    Hantar Permohonan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        // --- LOGIC: Hide/Show Kaedah Pelaksanaan (Identical to Agency Side) ---
        $('.kategori-radio').on('change', function() {
            let kategoriNama = $(this).data('nama');
            
            if (kategoriNama === "KHIDMAT RUNDING") {
                $('#kaedahPelaksanaanSection').hide();
                $('#kaedahp').removeAttr('required').val('');
            } else {
                $('#kaedahPelaksanaanSection').show();
                $('#kaedahp').attr('required', 'required');
            }
        });

        // Trigger on load for handling "old" data
        $('.kategori-radio:checked').trigger('change');

        // --- AJAX LOGIC: Fetching Agencies & Projects ---
        const kementerianDropdown = $('#kementerian');
        const agensiDropdown = $('#agensi');
        const projekDropdown = $('#prj');
        const isAgencyCheckbox = $('#isAgency');
        const lainLainInput = $('#lainLainInput');

        let originalProject = @json(old('prj'));
        let originalAgensiValue = @json(old('agensi'));

        function handleLainLain() {
            if (projekDropdown.val() === "LAIN-LAIN") {
                lainLainInput.show();
                $('#prjkbaru').prop("required", true);
            } else {
                lainLainInput.hide();
                $('#prjkbaru').prop("required", false);
            }
        }
        projekDropdown.on("change", handleLainLain);

        function fetchProjects() {
            const kemCode = kementerianDropdown.val();
            const agensiCode = agensiDropdown.val();
            const isRelated = isAgencyCheckbox.is(':checked');

            projekDropdown.empty().append('<option value="">Memuatkan Projek...</option>').prop('disabled', true);

            if (!kemCode) {
                projekDropdown.empty().append('<option value="">--SILA PILIH KEMENTERIAN DAHULU--</option>').prop('disabled', false);
                projekDropdown.append($('<option>', { value: 'LAIN-LAIN', text: 'PROJEK BARU' }));
                return;
            }

            $.ajax({
                url: "{{ route('pmo.permohonan.fetchProjects') }}",
                type: "POST",
                dataType: "json",
                data: {
                    _token: "{{ csrf_token() }}",
                    kementerian_code: kemCode,
                    agency_code: isRelated ? agensiCode : '', 
                    is_agency_related: isRelated
                },
                success: function (data) {
                    projekDropdown.empty().append('<option value="">-- SILA PILIH PROJEK --</option>');
                    $.each(data, function (i, item) {
                         if (item.IDPrj !== 'LAIN-LAIN') {
                            projekDropdown.append($('<option>', {
                                value: item.IDPrj,
                                text: item.Prj_Nama,
                                selected: item.IDPrj == originalProject
                            }));
                         }
                    });
                    projekDropdown.append($('<option>', { value: 'LAIN-LAIN', text: 'PROJEK BARU' }));
                    if (originalProject) {
                        projekDropdown.val(originalProject).trigger('change');
                        originalProject = null;
                    }
                    projekDropdown.prop('disabled', false).trigger('change');
                    handleLainLain();
                }
            });
        }

        kementerianDropdown.on("change", function () {
            const kemCode = $(this).val();
            agensiDropdown.empty().append('<option value=""></option>').prop('disabled', true);

            if (!kemCode) {
                agensiDropdown.prop('disabled', false);
                fetchProjects();
                return;
            }

            $.ajax({
                url: "{{ route('pmo.permohonan.fetchAgencies') }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}", kementerian_id: kemCode },
                success: function (data) {
                    agensiDropdown.empty().append('<option value=""></option>');
                    $.each(data, function (i, a) {
                        agensiDropdown.append($('<option>', { value: a.kod_agensi, text: a.nama_agensi }));
                    });
                    agensiDropdown.prop('disabled', false);
                    if (originalAgensiValue) {
                        agensiDropdown.val(originalAgensiValue).trigger('change');
                        originalAgensiValue = null;
                    }
                    fetchProjects(); 
                }
            });
        });

        agensiDropdown.on('change', fetchProjects);
        isAgencyCheckbox.on('change', fetchProjects);

        if (kementerianDropdown.val()) {
            kementerianDropdown.trigger('change');
        } else {
             projekDropdown.empty().append('<option value="">--SILA PILIH KEMENTERIAN DAHULU--</option>').prop('disabled', false);
             projekDropdown.append($('<option>', { value: 'LAIN-LAIN', text: 'PROJEK BARU' }));
        }
    });

    const kaedahpDropdown = $('#kaedahp');
    const kaedahBaruInput = $('#kaedahBaruInput');

    function checkKaedahLainLain() {
        if (kaedahpDropdown.val() === "LAIN-LAIN") {
            kaedahBaruInput.show();
            $('#kaedahp_baru').prop("required", true);
        } else {
            kaedahBaruInput.hide();
            $('#kaedahp_baru').prop("required", false).val('');
        }
    }

    // Trigger on change
    kaedahpDropdown.on("change", checkKaedahLainLain);

    // Trigger on load (for old input handling)
    checkKaedahLainLain();

    // Frontend Validation
    function validateForm() {
        const kategoriError = document.getElementById('kategoriError');
        const catalogError = document.getElementById('catalogError');
        let chkKategori = document.querySelectorAll("input[name=kategori]:checked");
        let chkBidang = document.querySelectorAll("input[name='bidang[]']:checked");
        let isValid = true;

        if (chkKategori.length === 0) {
            kategoriError.style.display = 'block';
            isValid = false;
        } else {
            kategoriError.style.display = 'none';
        }

        if (chkBidang.length === 0) {
            catalogError.style.display = 'block';
            isValid = false;
        } else {
            catalogError.style.display = 'none';
        }
        return isValid;
    }

    // Logic for File Upload UI (Alpine.js style but compatible with your current setup)
    function fileUploadHandler() {
        return {
            files: [],
            handleFileSelect(event) {
                const selectedFiles = Array.from(event.target.files);
                const maxFileSize = 10 * 1024 * 1024;
                const allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];

                selectedFiles.forEach(file => {
                    if (file.size > maxFileSize) {
                        alert(`Fail "${file.name}" melebihi saiz maksimum 10MB.`);
                        return;
                    }
                    if (!allowedMimes.includes(file.type)) {
                        alert(`Jenis fail "${file.name}" tidak dibenarkan.`);
                        return;
                    }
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
@endpush