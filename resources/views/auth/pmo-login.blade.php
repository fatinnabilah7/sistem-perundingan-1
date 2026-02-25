{{-- FILE: resources/views/auth/pmo-login.blade.php --}}
@extends('layouts.auth-layout')

@section('title', 'Log Masuk PMO')

@section('content')
    <h2 class="text-2xl font-bold text-white mb-6 text-center">Log Masuk PMO</h2>
    
    {{-- BAHAGIAN RALAT: Ditambah untuk memaparkan ralat validasi atau kredensial tidak sah --}}
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-500 bg-opacity-20 border border-red-500">
            <ul class="list-disc list-inside text-sm text-red-200">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- BAHAGIAN STATUS: Untuk mesej seperti 'Kata laluan telah dikemaskini' --}}
    @if (session('status'))
        <div class="mb-4 p-3 rounded-lg bg-green-500 bg-opacity-20 border border-green-500 text-sm text-green-200">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('pmo.login') }}">
        @csrf
        {{-- Input tersembunyi untuk jenis log masuk --}}
        <input type="hidden" name="login_type" value="pmo">

        <div class="mb-4">
            <label for="username" class="block text-gray-400 text-sm mb-2">Nama Pengguna</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" 
                class="w-full bg-white border @error('username') border-red-500 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" 
                required autofocus>
        </div>

        <div class="mb-6">
            <label for="password" class="block text-gray-400 text-sm mb-2">Kata Laluan</label>
            <input type="password" id="password" name="password" 
                class="w-full bg-white border @error('password') border-red-500 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:border-blue-500" 
                required>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300 shadow-lg">
            Log Masuk
        </button>
    </form>

    <div class="text-center text-sm mt-6">
        <a href="{{ route('password.request.pmo') }}" class="text-blue-400 hover:text-blue-300 transition-colors">Lupa Kata Laluan?</a>
    </div>

    <div class="text-center text-sm mt-8 border-t border-gray-700 pt-6">
        <a href="{{ route('agency.login') }}" class="text-gray-400 hover:text-white transition-colors">Log Masuk sebagai Agensi</a>
    </div>
@endsection