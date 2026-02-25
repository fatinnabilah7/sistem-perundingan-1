@extends('layouts.sidebar-pmo')

@section('header-title', 'PENGGUNA - KEMASKINI PROFIL')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6" x-data="{ isDisabled: true }">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Profil Anda</h5>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Ralat!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form x-ref="form" action="{{ route('pmo.pengguna.profil.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                       :disabled="isDisabled" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100 uppercase">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Emel</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                       :disabled="isDisabled" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100">
            </div>
            
            <div>
                <label for="telephone" class="block text-sm font-medium text-gray-700">No. Telefon</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $user->telephone) }}"
                       :disabled="isDisabled" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100">
            </div>

            @if($personel)
            <div>
                <label for="jawatan" class="block text-sm font-medium text-gray-700">Jawatan</label>
                <input type="text" id="jawatan" value="{{ $personel->JawatanPer }}" 
                       disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 uppercase">
            </div>
            @endif
<!-- 
            <div>
                <label for="peranan" class="block text-sm font-medium text-gray-700">Peranan</label>
                <input type="text" id="peranan" value="{{ $user->category }}" 
                       disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 uppercase">
            </div> -->

        </div>

        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" @click="isDisabled = false" x-show="isDisabled" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Kemaskini
            </button>
            <button type="submit" x-show="!isDisabled" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                Simpan
            </button>
            <button type="button" @click="isDisabled = true; $refs.form.reset()" x-show="!isDisabled" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Batal
            </button>
        </div>
    </form>
</div>
@endsection

