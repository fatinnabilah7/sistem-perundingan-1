{{-- FILE: resources/views/auth/register.blade.php --}}
@extends('layouts.auth-layout')

@section('title', 'Pendaftaran Akaun')

@section('content')
    <h2 class="text-2xl font-bold text-white mb-6 text-center">Pendaftaran Akaun Pengguna</h2>

    @if ($errors->any())
        <div class="mb-4">
            <ul class="mt-3 list-disc list-inside text-sm text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Buang x-data dan ganti dengan id borang yang bersih --}}
    <form id="registrationForm" method="POST" action="{{ route('register') }}">
        @csrf
        
        <div class="mb-3">
            <input type="text" name="name" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" placeholder="Nama Penuh" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" placeholder="ID Pengguna (Emel)" required value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <select name="kementerian" id="kementerian" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required>
                <option value="">-- PILIH KEMENTERIAN --</option>
                @foreach($kementerian as $kem)
                    <option value="{{ $kem->kod_kem }}">{{ $kem->nama_kem }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <select name="agensi" id="agensi" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 disabled:opacity-50" disabled required>
                <option value="">-- PILIH KEMENTERIAN DAHULU --</option>
            </select>
        </div>

        <div class="mb-3">
            <select name="jawatan" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required>
                <option value="">Sila Pilih Jawatan / Gred</option>
                 @foreach($jawatan as $jwtn)
                    <option value="{{ $jwtn->JawatanPer }}">{{ $jwtn->JawatanPer }} - {{ $jwtn->GredPer }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <input type="tel" name="notel" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" placeholder="No Telefon" required value="{{ old('notel') }}">
        </div>

        <div class="mb-3">
            <input type="password" name="password" id="password" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" placeholder="Kata Laluan" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" placeholder="Pengesahan Kata Laluan" required>
        </div>
        
        <div class="mb-3 flex items-center">
            <input type="checkbox" id="isJPICT" name="isJPICT" value="Y" class="h-4 w-4 rounded border-gray-300 text-indigo-600">
            <label for="isJPICT" class="ml-2 text-sm text-white">Adakah anda urusetia JPICT?</label>
        </div>

        <p id="pw-error" class="text-xs text-red-400 mb-2 hidden font-semibold"></p>
        <p class="text-xs text-gray-400 mb-4">"Kata Laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol."</p>
        
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">DAFTAR</button>
    </form>

    <div class="text-center text-sm mt-6">
        <a href="{{ route('agency.login') }}" class="text-blue-400 hover:text-blue-300">Kembali ke Log Masuk</a>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kemSelect = document.getElementById('kementerian');
        const agensiSelect = document.getElementById('agensi');
        const regForm = document.getElementById('registrationForm');
        const errorDisplay = document.getElementById('pw-error');

        // 1. Logik Dependent Dropdown (Ganti fetchAgencies)
        kemSelect.addEventListener('change', async function() {
            const kodKem = this.value;
            
            // Reset dropdown agensi
            agensiSelect.innerHTML = '<option value="">-- PILIH AGENSI --</option>';
            
            if (!kodKem) {
                agensiSelect.disabled = true;
                agensiSelect.innerHTML = '<option value="">-- PILIH KEMENTERIAN DAHULU --</option>';
                return;
            }

            try {
                agensiSelect.innerHTML = '<option value="">Memuatkan...</option>';
                
                const response = await fetch("{{ route('fetch.agencies') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ kod_kem: kodKem })
                });

                if (!response.ok) throw new Error('Ralat rangkaian server');

                const data = await response.json();
                const agencies = Array.isArray(data) ? data : Object.values(data);

                // Isi dropdown agensi
                let options = '<option value="">-- PILIH AGENSI --</option>';
                agencies.forEach(agency => {
                    options += `<option value="${agency.kod_agensi}">${agency.nama_agensi}</option>`;
                });
                
                agensiSelect.innerHTML = options;
                agensiSelect.disabled = false;

            } catch (error) {
                console.error('Gagal mengambil data agensi:', error);
                agensiSelect.innerHTML = '<option value="">Gagal memuat data</option>';
                agensiSelect.disabled = true;
            }
        });

        // 2. Logik Validasi Borang (Ganti validateForm)
        regForm.addEventListener('submit', function(event) {
            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{12,}$/;

            let message = "";

            if (!regex.test(password)) {
                message = "Ralat: Kata laluan mestilah 12 aksara dengan huruf besar, huruf kecil, nombor, dan simbol.";
            } else if (password !== confirmation) {
                message = "Ralat: Pengesahan kata laluan tidak sepadan.";
            }

            if (message) {
                event.preventDefault();
                errorDisplay.textContent = message;
                errorDisplay.classList.remove('hidden');
                errorDisplay.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                errorDisplay.classList.add('hidden');
            }
        });
    });
</script>
@endsection