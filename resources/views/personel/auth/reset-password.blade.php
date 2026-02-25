@extends('layouts.auth-layout')

@section('content')
    <h2 class="text-2xl font-bold mb-2 text-white">Set Semula Kata Laluan Personel</h2>
    <p class="text-gray-400 text-sm mb-6">Sila masukkan kata laluan baharu anda.</p>

    <form action="{{ route('personel.password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- Email Field (Readonly) --}}
        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-1">E-mel</label>
            <input type="email" name="email" 
                   value="{{ request()->email }}" 
                   class="w-full p-3 rounded bg-gray-700 border border-gray-600 text-gray-300 focus:outline-none focus:border-blue-500" 
                   readonly>
        </div>

        {{-- Password with Validation Pattern --}}
        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-1">Kata Laluan Baru</label>
            <input type="password" name="password" required
                   {{-- Regex Pattern: 12 chars, 1 Uppercase, 1 Lowercase, 1 Number, 1 Symbol --}}
                   pattern="(?=^.{12,}$)(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+}{&quot;:;'?/>.<,])(?!.*\s).*$"
                   title="Kata laluan hendaklah mempunyai sekurang-kurangnya 12 aksara termasuk 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol."
                   class="w-full p-3 rounded bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            
            {{-- Requirement Information Box --}}
            <div class="mt-2 p-3 bg-blue-900/30 border border-blue-500/50 rounded-lg">
                <p class="text-[11px] leading-relaxed text-blue-300">
                    <strong class="text-white">MAKLUMAN:</strong> Kata laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol.
                </p>
            </div>
        </div>

        {{-- Confirm Password --}}
        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-1">Sahkan Kata Laluan Baru</label>
            <input type="password" name="password_confirmation" required
                   class="w-full p-3 rounded bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition duration-200 shadow-lg">
            Simpan Kata Laluan
        </button>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="mt-4 p-3 bg-red-900/20 border border-red-500/50 rounded text-red-400 text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
@endsection