@extends('layouts.auth-layout')

@section('content')
<h2 class="text-2xl font-bold text-white mb-4 text-center">Set Semula Kata Laluan PMO</h2>

{{-- Status Message --}}
@if (session('status'))
    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded text-sm">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.update.pmo') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <div class="mb-4 text-left">
        <label class="block text-gray-400 text-sm mb-2">E-mel</label>
        <input type="email" value="{{ $email }}" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white opacity-70" readonly>
    </div>

    <div class="mb-4 text-left">
        <label for="password" class="block text-gray-400 text-sm mb-2 font-semibold">Kata Laluan Baru</label>
        <input type="password" id="password" name="password" 
               class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" 
               {{-- Browser-level Validation: 12 chars, 1 Uppercase, 1 Lowercase, 1 Number, 1 Symbol --}}
               pattern="(?=^.{12,}$)(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+}{&quot;:;'?/>.<,])(?!.*\s).*$"
               title="Kata laluan hendaklah mempunyai sekurang-kurangnya 12 aksara termasuk 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol."
               required autofocus>

        {{-- Requirement Information Box --}}
        <div class="mt-2 p-3 bg-blue-900/30 border border-blue-500/50 rounded-lg">
            <p class="text-[11px] leading-relaxed text-blue-300">
                <strong class="text-white">MAKLUMAN:</strong> Kata laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol.
            </p>
        </div>
    </div>

    <div class="mb-6 text-left">
        <label for="password_confirmation" class="block text-gray-400 text-sm mb-2 font-semibold">Sahkan Kata Laluan Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" 
               class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" 
               required>
    </div>

    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300 shadow-lg">
        Simpan Kata Laluan
    </button>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mt-4 p-3 bg-red-900/20 border border-red-500/50 rounded text-red-400 text-xs text-left">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
@endsection