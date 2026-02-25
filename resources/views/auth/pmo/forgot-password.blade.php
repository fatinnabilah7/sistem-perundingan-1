{{-- FILE: resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.auth-layout')

@section('title', 'Lupa Kata Laluan PMO')

@section('content')
    <h2 class="text-2xl font-bold text-white mb-4 text-center">Lupa Kata Laluan PMO</h2>
    <p class="text-gray-400 text-center mb-6">Masukkan alamat emel untuk mendapatkan pautan set semula katalaluan.</p>
    
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-400">
            {{ session('status') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="mb-4">
            <ul class="mt-3 list-disc list-inside text-sm text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email.pmo') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-gray-400 text-sm mb-2">E-mel</label>
            <input type="email" id="email" name="email" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" required autofocus>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">Hantar Pautan Set Semula</button>
    </form>

    <div class="text-center text-sm mt-6">
        <a href="{{ route('pmo.login') }}" class="text-blue-400 hover:text-blue-300">Kembali ke Log Masuk</a>
    </div>
@endsection
