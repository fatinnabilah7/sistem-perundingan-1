@extends('layouts.sidebar-pmo')

@section('header-title', 'PERTANYAAN / ADUAN - BAHARU')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Borang Pertanyaan / Aduan Baharu</h5>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berjaya!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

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

    {{-- FIX: Betulkan nama laluan (route) kepada 'pmo.pertanyaan-aduan.store' --}}
    <form action="{{ route('pmo.pertanyaan-aduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            
            {{-- Kementerian --}}
            <div>
                <label for="kementerian" class="block text-sm font-medium text-gray-700">Kementerian <span class="text-red-600">*</span></label>
                <select id="kementerian" name="kementerian" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">-- Sila Pilih Kementerian --</option>
                    @foreach($kementerianList as $kementerian)
                        {{-- FIX: Guna 'IDKem' untuk padan dengan Model dan Controller --}}
                        <option value="{{ $kementerian->IDKem }}" {{ old('kementerian') == $kementerian->IDKem ? 'selected' : '' }}>
                            {{ strtoupper($kementerian->nama_kem) }}
                        </option>
                    @endforeach
                </select>
                @error('kementerian')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Agensi --}}
            <div>
                <label for="agensi" class="block text-sm font-medium text-gray-700">Agensi <span class="text-red-600">*</span></label>
                <select id="agensi" name="agensi" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" disabled>
                    <option value="">-- SILA PILIH KEMENTERIAN DAHULU --</option>
                </select>
                @error('agensi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bahagian & Emel --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="bahagian" class="block text-sm font-medium text-gray-700">Bahagian <span class="text-red-600">*</span></label>
                    <input type="text" id="bahagian" name="bahagian" value="{{ old('bahagian') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm uppercase">
                    @error('bahagian')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="emel" class="block text-sm font-medium text-gray-700">E-mel <span class="text-red-600">*</span></label>
                    <input type="email" id="emel" name="emel" value="{{ old('emel', auth()->user()->email) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('emel')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- No. Telefon --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="no_pejabat" class="block text-sm font-medium text-gray-700">No. Tel. Pejabat <span class="text-red-600">*</span></label>
                    <input type="text" id="no_pejabat" name="no_pejabat" value="{{ old('no_pejabat') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('no_pejabat')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="no_bimbit" class="block text-sm font-medium text-gray-700">No. Tel. Bimbit</label>
                    <input type="text" id="no_bimbit" name="no_bimbit" value="{{ old('no_bimbit') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>
            
            {{-- Jenis --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis <span class="text-red-600">*</span></label>
                <div class="mt-2 flex space-x-4">
                    <div class="flex items-center">
                        <input id="aduan" name="jenis" type="radio" value="ADUAN" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('jenis', 'ADUAN') == 'ADUAN' ? 'checked' : '' }}>
                        <label for="aduan" class="ml-3 block text-sm font-medium text-gray-700">ADUAN</label>
                    </div>
                    <div class="flex items-center">
                        <input id="pertanyaan" name="jenis" type="radio" value="PERTANYAAN" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('jenis') == 'PERTANYAAN' ? 'checked' : '' }}>
                        <label for="pertanyaan" class="ml-3 block text-sm font-medium text-gray-700">PERTANYAAN</label>
                    </div>
                </div>
                @error('jenis')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tajuk --}}
            <div>
                <label for="tajuk" class="block text-sm font-medium text-gray-700">Tajuk <span class="text-red-600">*</span></label>
                <input type="text" id="tajuk" name="tajuk" value="{{ old('tajuk') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm uppercase">
                @error('tajuk')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm uppercase">{{ old('keterangan') }}</textarea>
            </div>
            
            {{-- Muat Naik Dokumen --}}
            <div>
                <label for="fail_sokongan" class="block text-sm font-medium text-gray-700">Muat Naik Dokumen Sokongan</label>
                <input type="file" id="fail_sokongan" name="fail_sokongan" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-xs text-gray-500">Format: PDF, GIF, PNG, JPG, JPEG. Saiz maks: 10MB.</p>
                @error('fail_sokongan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end space-x-4">
                {{-- FIX: Betulkan nama laluan (route) kepada 'pmo.pertanyaan-aduan.index' --}}
                <a href="{{ route('pmo.pertanyaan-aduan.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    Simpan
                </button>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kementerianDropdown = document.getElementById('kementerian');
    const agensiDropdown = document.getElementById('agensi');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function loadAgencies(kementerianId, selectedAgensiId = null) {
        agensiDropdown.innerHTML = '<option value="">Memuatkan...</option>';
        agensiDropdown.disabled = true;

        if (!kementerianId) {
            agensiDropdown.innerHTML = '<option value="">-- SILA PILIH KEMENTERIAN DAHULU --</option>';
            return;
        }

        {{-- FIX: Betulkan nama laluan (route) kepada 'pmo.pertanyaan-aduan.fetchAgensi' --}}
        fetch('{{ route("pmo.pertanyaan-aduan.fetchAgensi") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ kementerian_id: kementerianId })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            agensiDropdown.innerHTML = '<option value="">-- SILA PILIH AGENSI --</option>';
            data.forEach(function (agensi) {
                const option = document.createElement('option');
                {{-- FIX: Guna 'id' (iaitu IDAgensi) untuk padan dengan Controller --}}
                option.value = agensi.id; 
                option.textContent = agensi.nama_agensi.toUpperCase();

                if (selectedAgensiId && agensi.id == selectedAgensiId) {
                    option.selected = true;
                }

                agensiDropdown.appendChild(option);
            });
            agensiDropdown.disabled = false;
        })
        .catch(error => {
            console.error('Error fetching agensi:', error);
            agensiDropdown.innerHTML = '<option value="">Gagal memuatkan data</option>';
        });
    }

    kementerianDropdown.addEventListener('change', function () {
        loadAgencies(this.value);
    });

    // --- LOGIK BARU UNTUK 'OLD()' ---
    // Ini akan memuatkan semula 'agensi' jika borang gagal disahkan
    const oldKementerianId = "{{ old('kementerian') }}";
    const oldAgensiId = "{{ old('agensi') }}";

    if (oldKementerianId) {
        loadAgencies(oldKementerianId, oldAgensiId);
    }
    // --- TAMAT LOGIK BARU ---
});
</script>
@endpush
