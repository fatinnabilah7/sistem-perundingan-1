@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - DAFTAR PROJEK BARU')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6" 
     x-data="dependentDropdown('{{ old('NamaKem') }}', '{{ old('NamaAgensi') }}')">
    <h5 class="text-xl font-semibold mb-4">Daftar Projek Baru</h5>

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

    <form action="{{ route('pmo.senggara.projek.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            {{-- Nama Projek --}}
            <div>
                <label for="Prj_Nama" class="block text-sm font-medium text-gray-700">Nama Projek</label>
                <input type="text" name="Prj_Nama" id="Prj_Nama"
                    value="{{ old('Prj_Nama') }}"
                    required
                    class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm uppercase">
            </div>

            {{-- Kementerian --}}
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Kementerian</label>
                <select name="NamaKem" x-model="selectedKementerian" @change="fetchAgensi"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required>
                    <option value="">-- PILIH KEMENTERIAN --</option>
                    @foreach($kementerianList as $kem)
                         <option value="{{ $kem->kod_kem }}" {{ old('NamaKem') == $kem->kod_kem ? 'selected' : '' }}>
        {{ $kem->nama_kem }}
    </option>
                    @endforeach
                </select>
            </div>

            {{-- Agensi --}}
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Agensi</label>
                <select name="NamaAgensi" x-model="selectedAgensi"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required>
                    <option value="" x-show="agencies.length === 0">-- PILIH KEMENTERIAN DAHULU --</option>
                    <template x-for="agency in agencies" :key="agency.kod_agensi">
                        <option :value="agency.kod_agensi" x-text="agency.nama_agensi"></option>
                    </template>
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label for="Prj_Status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="Prj_Status" id="Prj_Status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="1" {{ old('Prj_Status') == 1 ? 'selected' : '' }}>AKTIF</option>
                    <option value="0" {{ old('Prj_Status') == 0 ? 'selected' : '' }}>TIDAK AKTIF</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.projek.index') }}"
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
            <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Daftar</button>
        </div>
    </form>
</div>
@endsection
@section('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dependentDropdown', (initialKem = '', initialAgensi = '') => ({
        selectedKementerian: initialKem,
        selectedAgensi: initialAgensi, // It's safe to initialize here
        agencies: [],
        isLoading: false,

        init() {
            // If an initial ministry is set (from old input), fetch its agencies on load.
            if (this.selectedKementerian) {
                // We don't need to set selectedAgensi here anymore,
                // we just need to load the list. The x-model will handle the selection
                // once the options are available.
                this.fetchAgensi();
            }
        },

        async fetchAgensi() {
            // If no ministry is selected, clear the agencies list and exit.
            if (!this.selectedKementerian) {
                this.agencies = [];
                this.selectedAgensi = '';
                return;
            }

            // When a user selects a *new* ministry, clear the previous agency selection.
            // This check prevents clearing the 'old()' value on the initial load.
            if (event && event.type === 'change') {
                 this.selectedAgensi = '';
            }

            this.isLoading = true;

            try {
                const response = await fetch('{{ route("pmo.senggara.projek.fetchAgensi") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector("meta[name='csrf-token']").content
                    },
                    body: JSON.stringify({ kod_kem: this.selectedKementerian })
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status: ${response.status}`);
                }

                this.agencies = await response.json();

                // **THE FIX IS HERE**
                // After fetching and populating 'agencies', wait for the DOM to update.
                // Then, ensure the 'selectedAgensi' (from old input) is correctly applied.
                // This handles the case where the list loads and the old value needs to be re-selected.
                this.$nextTick(() => {
                    // This re-assignment is crucial for ensuring the value is selected
                    // after the <option> elements are rendered in the browser.
                    this.selectedAgensi = initialAgensi;
                });


            } catch (error) {
                console.error('Failed to fetch agencies:', error);
                this.agencies = []; // Clear agencies on error
            } finally {
                this.isLoading = false;
            }
        }
    }));
});
</script>
@endsection
