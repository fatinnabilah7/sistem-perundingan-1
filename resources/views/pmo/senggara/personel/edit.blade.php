@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI PERSONEL')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Maklumat Personel</h5>

    <form action="{{ route('pmo.senggara.personel.update', $personel->IDPersonel) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <!-- Nama Penuh -->
            <div>
                <label for="NamaPer" class="block text-sm font-medium text-gray-700">Nama Penuh</label>
                <input type="text" name="NamaPer" id="NamaPer" value="{{ old('NamaPer', $personel->NamaPer) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
                @error('NamaPer')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- E-mel -->
           <div>
    <label for="EmelPer" class="block text-sm font-medium text-gray-700">ID Pengguna (E-mel)</label>
    <div class="mt-1 flex rounded-md shadow-sm">
        <input type="text" name="EmelPer" id="EmelPer" 
               value="{{ old('EmelPer', $personel->EmelPer) }}" required
               class="flex-1 block w-full px-3 py-2 border border-gray-300 rounded-l-md focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
               placeholder="nama.pengguna">
        <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
            @jdn.gov.my
        </span>
    </div>
    @error('EmelPer')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

            <!-- Jawatan -->
            <div>
                <label for="JawatanPer" class="block text-sm font-medium text-gray-700">Jawatan</label>
                <input type="text" name="JawatanPer" id="JawatanPer" value="{{ old('JawatanPer', $personel->JawatanPer) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
                @error('JawatanPer')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>



<div>
    <label for="trek_select" class="block text-sm font-medium text-gray-700">Seksyen (Trek)</label>
    <select id="trek_select" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        <option value="">-- Pilih Seksyen --</option>
        @foreach($treks as $t)
            <option value="{{ $t->trek }}" {{ (old('trek_select', $currentCatalog->trek ?? '') == $t->trek) ? 'selected' : '' }}>
                {{ $t->trek }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label for="id_catalog" class="block text-sm font-medium text-gray-700">Unit (Skop)</label>
    <select name="id_catalog" id="id_catalog" required
            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        <option value="">-- Pilih Unit --</option>
    </select>
    @error('id_catalog')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
            <!-- No. Telefon -->
            <div>
                <label for="NoHPis" class="block text-sm font-medium text-gray-700">No. Telefon</label>
                <input type="text" name="NoHPis" id="NoHPis" value="{{ old('NoHPis', $personel->NoHPis) }}"
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>

        </div>

        <!-- Tombol -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.personel.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kemaskini
            </button>
        </div>
    </form>
</div>

<script>
    const catalogData = @json($catalog);
    const trekSelect = document.getElementById('trek_select');
    const unitSelect = document.getElementById('id_catalog');
    const emailInput = document.getElementById('EmelPer');
    
    // Existing ID from the database
    const selectedUnitId = "{{ old('id_catalog', $personel->id_catalog) }}";

    function updateUnitDropdown(selectedTrek, currentUnitId = null) {
        unitSelect.innerHTML = '<option value="">-- Pilih Unit --</option>';
        
        if (selectedTrek) {
            const filtered = catalogData.filter(item => item.trek === selectedTrek);
            
            filtered.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.skop;
                // Pre-select if it matches the saved ID
                if (currentUnitId && item.id == currentUnitId) {
                    option.selected = true;
                }
                unitSelect.appendChild(option);
            });
        }
    }

    // Initialize on page load
    window.addEventListener('load', () => {
        updateUnitDropdown(trekSelect.value, selectedUnitId);
    });

    // Handle manual changes
    trekSelect.addEventListener('change', function() {
        updateUnitDropdown(this.value);
    });

    // Control: Email username stripping
    emailInput.addEventListener('blur', function() {
        if (this.value.includes('@')) {
            this.value = this.value.split('@')[0];
        }
    });
</script>
@endsection
