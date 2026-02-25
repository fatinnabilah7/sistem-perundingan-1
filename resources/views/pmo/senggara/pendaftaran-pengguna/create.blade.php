@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - PENDAFTARAN PENGGUNA')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Borang Pendaftaran Pengguna Baharu</h5>

    <form action="{{ route('pmo.senggara.pendaftaran-pengguna.store') }}" method="POST">
        @csrf
        <div class="space-y-4">

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh <span class="text-red-600">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full uppercase px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">E-mel <span class="text-red-600">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="noTel" class="block text-sm font-medium text-gray-700">No. Telefon <span class="text-red-600">*</span></label>
                <input type="text" name="noTel" id="noTel" value="{{ old('noTel') }}" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('noTel') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="kementerian" class="block text-sm font-medium text-gray-700">Kementerian <span class="text-red-600">*</span></label>
                <select name="kementerian" id="kementerian" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- PILIH KEMENTERIAN --</option>
                    @foreach ($kementerianList as $kem)
                        <option value="{{ $kem->kod_kem }}" {{ old('kementerian') == $kem->kod_kem ? 'selected' : '' }}>{{ $kem->nama_kem }}</option>
                    @endforeach
                </select>
                @error('kementerian') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="agensi" class="block text-sm font-medium text-gray-700">Agensi <span class="text-red-600">*</span></label>
                <select name="agensi" id="agensi" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- PILIH KEMENTERIAN DAHULU --</option>
                </select>
                @error('agensi') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jawatan" class="block text-sm font-medium text-gray-700">Jawatan / Gred <span class="text-red-600">*</span></label>
                <select name="jawatan" id="jawatan" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- PILIH JAWATAN --</option>
                     @foreach ($skimList as $skim)
                        <option value="{{ strtoupper($skim->skim_perkhidmatan) }} - {{ $skim->gred }}" {{ old('jawatan') == (strtoupper($skim->skim_perkhidmatan) . ' - ' . $skim->gred) ? 'selected' : '' }}>
                            {{ strtoupper($skim->skim_perkhidmatan) }} - {{ $skim->gred }}
                        </option>
                    @endforeach
                </select>
                @error('jawatan') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Laluan <span class="text-red-600">*</span></label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <p class="mt-2 text-xs text-gray-500">Mestilah sekurang-kurangnya 12 aksara, mengandungi huruf besar, huruf kecil, nombor, dan simbol.</p>
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="isJPICT" name="isJPICT" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="isJPICT" class="font-medium text-gray-700">Adakah anda urusetia JPICT?</label>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="isEmel" name="isEmel" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="isEmel" class="font-medium text-gray-700">Hantar makluman Pendaftaran Akaun kepada pengguna?</label>
                </div>
            </div>

        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.pendaftaran-pengguna.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Daftar</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kementerianDropdown = document.getElementById('kementerian');
    const agensiDropdown = document.getElementById('agensi');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    kementerianDropdown.addEventListener('change', function () {
        const kementerianId = this.value;
        agensiDropdown.innerHTML = '<option value="">Memuat turun...</option>';

        if (!kementerianId) {
            agensiDropdown.innerHTML = '<option value="">-- PILIH KEMENTERIAN DAHULU --</option>';
            return;
        }

        fetch("{{ route('pmo.senggara.pendaftaran-pengguna.fetchAgensi') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ kementerian_id: kementerianId })
        })
        .then(response => response.json())
        .then(data => {
            let options = '<option value="">-- PILIH AGENSI --</option>';
            data.forEach(function (agensi) {
                options += `<option value="${agensi.IDAgensi}">${agensi.nama_agensi}</option>`;
            });
            agensiDropdown.innerHTML = options;
        })
        .catch(error => {
            console.error('Error:', error);
            agensiDropdown.innerHTML = '<option value="">Gagal memuat turun data</option>';
        });
    });
});
</script>
@endsection
