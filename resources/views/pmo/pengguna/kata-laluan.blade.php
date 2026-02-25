@extends('layouts.sidebar-pmo')

@section('header-title', 'PENGGUNA - KEMASKINI KATA LALUAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Kata Laluan Anda</h5>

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

    <form action="{{ route('pmo.pengguna.kata-laluan.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">ID Pengguna</label>
                <input type="text" id="username" value="{{ auth()->user()->username }}" 
                       disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
            </div>

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Laluan Semasa</label>
                <input type="password" name="current_password" id="current_password" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700">Kata Laluan Baharu</label>
                <input type="password" name="new_password" id="new_password" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Sahkan Kata Laluan Baharu</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <p class="text-sm text-gray-600">
                <b>MAKLUMAN:</b> Kata laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol.
            </p>
        </div>

        <div class="mt-6 flex justify-end space-x-4">
             <a href="{{ route('pmo.pengguna.profil') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Kembali
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
