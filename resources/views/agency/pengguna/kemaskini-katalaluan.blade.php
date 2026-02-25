{{-- FILE: resources/views/pengguna/kemaskini-katalaluan.blade.php --}}
@extends('layouts.app')

@section('header-title', 'KEMASKINI KATA LALUAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berjaya!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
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

    <form action="{{ route('agency.pengguna.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4 max-w-2xl mx-auto">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">ID Pengguna (Emel)</label>
                <input type="email" id="email" value="{{ $user->email }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
            </div>
            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Laluan Semasa</label>
                <input type="password" id="current_password" name="current_password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Laluan Baharu</label>
                <input type="password" id="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Sahkan Kata Laluan Baharu</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            </div>
        </div>

        <p class="text-xs text-gray-600 mt-4 max-w-2xl mx-auto">
            <b>MAKLUMAN:</b> Kata Laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil dan simbol.
        </p>

        <div class="mt-6 flex justify-center space-x-4">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
