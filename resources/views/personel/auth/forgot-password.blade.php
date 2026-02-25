{{-- FILE: resources/views/personel/auth/forgot-password.blade.php --}}
@extends('layouts.auth-layout')

@section('content')

    
            <h2 class="text-2xl font-bold text-white text-center mb-2">Lupa Kata Laluan Personel</h2>
            <p class="text-gray-400 text-center mb-8 text-sm">Masukkan ID emel untuk mendapatkan pautan set semula katalaluan.</p>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-500/20 border border-green-500 text-green-400 rounded text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('personel.password.email') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm mb-2">E-mel (tanpa @)</label>
                    <input type="text" name="EmelPer" 
                        class="w-full bg-white rounded-md p-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="ID Personel" required>
                    @error('EmelPer')
                        <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-md transition duration-200">
                    Hantar Pautan Set Semula
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="{{ route('personel.login') }}" class="text-gray-400 hover:text-white text-sm">Kembali ke Log Masuk</a>
            </div>
    
@endsection