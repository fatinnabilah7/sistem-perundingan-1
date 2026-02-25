{{--
|--------------------------------------------------------------------------
| The Complete and Final edit.blade.php File
|--------------------------------------------------------------------------
--}}

@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI PENGGUNA')

@push('styles')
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
    <h5 class="text-xl font-semibold mb-4">Kemaskini Maklumat Pengguna</h5>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sila betulkan ralat berikut:</strong>
            <ul class="mt-3 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pmo.senggara.pendaftaran-pengguna.update', $pengguna->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama, Email, No. Tel --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $pengguna->nama_penuh) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm uppercase">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">E-mel <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="noTel" class="block text-sm font-medium text-gray-700">No. Telefon <span class="text-red-500">*</span></label>
                    <input type="text" id="noTel" name="noTel" value="{{ old('noTel', $pengguna->notel) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                {{-- Jawatan --}}
                <div>
                    <label for="jawatan" class="block text-sm font-medium text-gray-700">Jawatan / Gred <span class="text-red-500">*</span></label>
                    <select id="jawatan" name="jawatan" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value=""></option>
                        @foreach($skimList as $skim)
                            <option value="{{ $skim->skim_perkhidmatan }} - {{ $skim->gred }}">
                                {{ strtoupper($skim->skim_perkhidmatan) }} - {{ $skim->gred }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Kementerian --}}
                <div>
                    <label for="kementerian" class="block text-sm font-medium text-gray-700">Kementerian <span class="text-red-500">*</span></label>
                    <select id="kementerian" name="kementerian" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value=""></option>
                        @foreach($kementerianList as $kementerian)
                            <option value="{{ $kementerian->kod_kem }}">
                                {{ $kementerian->nama_kem }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Agensi --}}
                <div>
                    <label for="agensi" class="block text-sm font-medium text-gray-700">Agensi <span class="text-red-500">*</span></label>
                    <select id="agensi" name="agensi" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value=""></option>
                    </select>
                </div>

            </div>
            
            <div class="mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="isJPICT" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('isJPICT', $pengguna->isJPICT) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-600">Adakah anda urusetia JPICT?</span>
                </label>
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('pmo.senggara.pendaftaran-pengguna.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Kemaskini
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
    $(document).ready(function() {
        // --- 1. DEFINE ORIGINAL VALUES ---
        const originalJawatanValue = @json(old('jawatan', $pengguna->jawatan));
        const originalKementerianValue = @json(old('kementerian', $pengguna->kementerian));
        const originalAgensiValue = @json(old('agensi', $pengguna->agensi));

        const jawatanDropdown = $('#jawatan');
        const kementerianDropdown = $('#kementerian');
        const agensiDropdown = $('#agensi');
        
        let initialAgencyFetch = true;

        // --- 2. INITIALIZE SELECT2 ---
        // jawatanDropdown.select2({ placeholder: '-- PILIH JAWATAN --', allowClear: true });
        // kementerianDropdown.select2({ placeholder: '-- PILIH KEMENTERIAN --', allowClear: true });
        // agensiDropdown.select2({ placeholder: '-- PILIH KEMENTERIAN DAHULU --', allowClear: true });

        // --- 3. EVENT HANDLER FOR KEMENTERIAN ---
        kementerianDropdown.on('change', function() {
            const kementerianId = $(this).val();
            
            agensiDropdown.empty().append('<option value=""></option>').prop('disabled', true);
            //agensiDropdown.select2({ placeholder: 'Memuatkan...' });

            if (!kementerianId) {
                agensiDropdown.prop('disabled', false).trigger('change');
                //agensiDropdown.select2({ placeholder: '-- PILIH KEMENTERIAN DAHULU --' });
                return;
            }

            $.ajax({
                url: "{{ route('pmo.senggara.pendaftaran-pengguna.fetchAgensi') }}",
                type: 'POST',
                dataType: 'json',
                data: { kementerian_id: kementerianId, _token: '{{ csrf_token() }}' },
                success: function(data) {
                    agensiDropdown.empty().append('<option value=""></option>');
                    
                    $.each(data, function(key, agensi) {
                        agensiDropdown.append($('<option>', {
                            value: agensi.kod_agensi,
                            text: agensi.nama_agensi
                        }));
                    });

                    agensiDropdown.prop('disabled', false).trigger('change');
                    //agensiDropdown.select2({ placeholder: '-- SILA PILIH AGENSI --' });
                    
                    // Only set the original agency value on the very first fetch
                    if (initialAgencyFetch && originalAgensiValue) {
                        agensiDropdown.val(originalAgensiValue).trigger('change');
                        initialAgencyFetch = false;
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);
                    agensiDropdown.select2({ placeholder: 'Gagal memuatkan data' });
                    agensiDropdown.prop('disabled', false).trigger('change');
                }
            });
        });

        // --- 4. SET INITIAL VALUES ---
        // This sets the saved values after the page and plugins are fully ready.
        jawatanDropdown.val(originalJawatanValue).trigger('change');
        kementerianDropdown.val(originalKementerianValue).trigger('change');
    });
</script>
@endpush