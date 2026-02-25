{{-- FILE: resources/views/pengguna/kemaskini-profil.blade.php --}}
@extends('layouts.app')

@section('header-title', 'KEMASKINI PROFIL')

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

    <form action="{{ route('agency.pengguna.profil.update') }}" method="POST" x-data="{ isEditing: false }">
        @csrf
        @method('PATCH')

        <div class="space-y-4 max-w-2xl mx-auto">
            <div>
                <label for="nama_penuh" class="block text-sm font-medium text-gray-700">Nama Pengguna</label>
                <input type="text" id="nama_penuh" name="nama_penuh" value="{{ strtoupper($user->nama_penuh) }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
            </div>
            <div>
                <label for="kementerian" class="block text-sm font-medium text-gray-700">Kementerian</label>
                <input type="text" id="kementerian" name="kementerian" value="{{ strtoupper($user->kementerian) }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
            </div>
            <div>
                <label for="agensi" class="block text-sm font-medium text-gray-700">Agensi</label>
                <input type="text" id="agensi" name="agensi" value="{{ strtoupper($user->agensi) }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Emel</label>
                <input type="email" id="email" name="email" value="{{ $user->email }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
            </div>
            <div>
                <label for="jawatan" class="block text-sm font-medium text-gray-700">Jawatan</label>
                <input type="text" id="jawatan" name="jawatan" value="{{ strtoupper($user->jawatan) }}" :disabled="!isEditing" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :class="{ 'bg-gray-100': !isEditing, 'bg-white': isEditing }">
            </div>
            <div>
                <label for="notel" class="block text-sm font-medium text-gray-700">No Telefon</label>
                <input type="text" id="notel" name="notel" value="{{ $user->notel }}" :disabled="!isEditing" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :class="{ 'bg-gray-100': !isEditing, 'bg-white': isEditing }">
            </div>
            <div class="flex items-center">
                <input type="checkbox" id="isJPICT" name="isJPICT" value="Y" {{ $user->isJPICT == 'Y' ? 'checked' : '' }} :disabled="!isEditing" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="isJPICT" class="ml-2 block text-sm text-gray-900">Urusetia JPICT</label>
            </div>
        </div>

        <div class="mt-6 flex justify-center space-x-4">
            <div x-show="!isEditing">
                <button type="button" @click="isEditing = true" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Kemaskini
                </button>
            </div>
            <div x-show="isEditing" x-cloak>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Simpan
                </button>
            </div>
            <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
