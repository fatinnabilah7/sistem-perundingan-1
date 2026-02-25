{{-- FILE: resources/views/auth/login.blade.php --}}
@extends('layouts.auth-layout')

@section('title', 'Log Masuk Agensi')

@section('content')
    <h2 class="text-2xl font-bold text-white mb-6 text-center">Log Masuk Agensi</h2>

    <!-- Session Status -->

    @if (session('status')) 
    <div class="mb-4 p-3 bg-green-500/20 border border-green-500 text-green-400 rounded-lg text-sm text-center font-bold"> 
    {{ session('status') }} 
    </div> 
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="mb-4">
            <div class="font-medium text-red-500">Whoops! Something went wrong.</div>
            <ul class="mt-3 list-disc list-inside text-sm text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('agency.login.post') }}">
        @csrf
        <input type="hidden" name="login_type" id="login_type" value="agensi">

        <div class="mb-4">
            <label for="email" class="block text-gray-400 text-sm mb-2">ID Pengguna (Emel)</label>
            <input type="email" id="email" name="email" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" required autofocus>
        </div>
        <div class="mb-6">
            <label for="password" class="block text-gray-400 text-sm mb-2">Kata Laluan</label>
            <input type="password" id="password" name="password" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">Log Masuk</button>
    </form>

    <div class="text-center text-sm mt-6">
        <span class="text-white">Tiada Akaun? </span>
        <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300">Daftar Akaun</a>
        <span class="mx-2 text-gray-500">|</span>
        <a href="{{ route('password.request') }}" class="text-blue-400 hover:text-blue-300">Lupa Kata Laluan?</a>
    </div>
    
    <div class="text-center text-sm mt-8">
        <a href="{{ route('pmo.login') }}" class="text-gray-400 hover:text-white">Log Masuk sebagai PMO</a>
    </div>
@endsection
