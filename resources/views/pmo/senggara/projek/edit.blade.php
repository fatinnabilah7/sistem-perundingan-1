@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI PROJEK')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6"
     x-data="dependentDropdown('{{ old('NamaKem', $projek->NamaKem) }}', '{{ old('NamaAgensi', $projek->NamaAgensi) }}')">

    <h5 class="text-xl font-semibold mb-4">Kemaskini Maklumat Projek</h5>

    {{-- Papar error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Sila betulkan ralat berikut:</strong>
            <ul class="mt-3 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pmo.senggara.projek.update', $projek->IDPrj) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            {{-- Nama Projek --}}
            <div>
                <label for="Prj_Nama" class="block text-sm font-medium text-gray-700">Nama Projek</label>
                <input type="text" name="Prj_Nama" id="Prj_Nama"
                       value="{{ old('Prj_Nama', $projek->Prj_Nama) }}"
                       required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm uppercase">
            </div>

            {{-- Kementerian --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Kementerian</label>
                <select name="NamaKem"
                        x-model="selectedKementerian"
                        @change="fetchAgensi"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800"
                        required>
                    <option value="">-- PILIH KEMENTERIAN --</option>
              {{-- This is the updated code --}}
@foreach($kementerianList as $kem)
    <option value="{{ $kem->kod_kem }}" {{ old('NamaKem', $projek->NamaKem) == $kem->kod_kem ? 'selected' : '' }}>
        {{ $kem->nama_kem }}
    </option>
@endforeach
                </select>
            </div>

            {{-- Agensi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Agensi</label>
                <select name="NamaAgensi" x-model="selectedAgensi"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800"
                        required>
                    <option value="" x-show="agencies.length === 0">-- PILIH KEMENTERIAN DAHULU --</option>
                    <template x-for="agency in agencies" :key="agency.kod_agensi">
                        <option :value="agency.kod_agensi" x-text="agency.nama_agensi"></option>
                    </template>
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label for="Prj_Status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="Prj_Status" id="Prj_Status"
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="1" {{ old('Prj_Status', $projek->Prj_Status) == 1 ? 'selected' : '' }}>AKTIF</option>
                    <option value="0" {{ old('Prj_Status', $projek->Prj_Status) == 0 ? 'selected' : '' }}>TIDAK AKTIF</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.projek.index') }}"
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Kemaskini
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dependentDropdown', (initialKem = '', initialAgensi = '') => ({
        selectedKementerian: initialKem || '',
        selectedAgensi: initialAgensi || '',
        agencies: [],

        init() {
            if (this.selectedKementerian) {
                this.fetchAgensi();
            }

            const oldAg = @json(old('NamaAgensi'));
            if (oldAg) this.selectedAgensi = oldAg;
        },

        // In edit.blade.php

async fetchAgensi() {
    // --- DEBUG LINE 1 ---
    console.log('Attempting to fetch agencies for kod_kem:', this.selectedKementerian);

    if (!this.selectedKementerian) {
        this.agencies = [];
        this.selectedAgensi = '';
        return;
    }

    try {
        const res = await fetch('{{ route("pmo.senggara.projek.fetchAgensi") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector("meta[name='csrf-token']").content,
            },
            body: JSON.stringify({ kod_kem: this.selectedKementerian })
        });

        if (!res.ok) throw new Error('Server response not ok: ' + res.status);

        const data = await res.json();

        // --- DEBUG LINE 2 ---
        console.log('Data received from server:', data);

        this.agencies = data;

        this.$nextTick(() => {
            if (initialAgensi) {
                this.selectedAgensi = initialAgensi;
                initialAgensi = '';
            }
        });
    } catch (e) {
        console.error('Gagal fetch agensi:', e);
        this.agencies = [];
    }
}
    }))
})
</script>
@endsection
