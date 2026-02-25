@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - TAMBAH PERSONEL')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Tambah Personel Baharu</h5>

    <form action="{{ route('pmo.senggara.personel.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <!-- Nama Penuh -->
            <div>
                <label for="NamaPer" class="block text-sm font-medium text-gray-700">Nama Penuh</label>
                <input type="text" name="NamaPer" id="NamaPer" value="{{ old('NamaPer') }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
                @error('NamaPer')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- E-mel -->
<div>
    <label for="EmelPer" class="block text-sm font-medium text-gray-700">ID Pengguna (E-mel)</label>
    <div class="mt-1 flex rounded-md shadow-sm">
        <input type="text" name="EmelPer" id="EmelPer" value="{{ old('EmelPer') }}" required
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
                <input type="text" name="JawatanPer" id="JawatanPer" value="{{ old('JawatanPer') }}" required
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
            <option value="{{ $t->trek }}">{{ $t->trek }}</option>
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
                <input type="text" name="NoHPis" id="NoHPis" value="{{ old('NoHPis') }}"
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>

        </div>

        <!-- Tombol -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.personel.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Simpan
            </button>
        </div>
    </form>
</div>

<script>
    // 1. Data passed from Controller
    const catalogData = @json($catalog);
    
    // 2. Element Selectors
    const trekSelect = document.getElementById('trek_select');
    const unitSelect = document.getElementById('id_catalog');
    const emailInput = document.getElementById('EmelPer');

    // 3. Dropdown Control Logic
    trekSelect.addEventListener('change', function() {
        const selectedTrek = this.value;
        
        // Reset Unit options
        unitSelect.innerHTML = '<option value="">-- Pilih Unit --</option>';
        
        if (selectedTrek) {
            // Filter catalog data based on image mapping (trek -> skop)
            const filtered = catalogData.filter(item => item.trek === selectedTrek);
            
            filtered.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id; // Saves to id_catalog
                option.textContent = item.skop;
                unitSelect.appendChild(option);
            });
        } else {
            unitSelect.innerHTML = '<option value="">-- Sila pilih Seksyen dahulu --</option>';
        }
    });

 

emailInput.addEventListener('blur', function() {
    // If the user pasted a full email, this strips everything from '@' onwards
    if (this.value.includes('@')) {
        this.value = this.value.split('@')[0];
    }

    });
</script>
@endsection