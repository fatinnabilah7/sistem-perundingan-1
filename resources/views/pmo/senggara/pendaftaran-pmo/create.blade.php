@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - PENDAFTARAN PMO')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Borang Pendaftaran PMO Baharu</h5>

    <form action="{{ route('pmo.senggara.pendaftaran-pmo.store') }}" method="POST">
        @csrf
        <div class="space-y-4">

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh <span class="text-red-600">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full uppercase px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">E-mel <span class="text-red-600">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username <span class="text-red-600">*</span></label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('username') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label for="telephone" class="block text-sm font-medium text-gray-700">No. Telefon <span class="text-red-600">*</span></label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('telephone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Laluan <span class="text-red-600">*</span></label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <p class="mt-2 text-xs text-gray-500">Mestilah sekurang-kurangnya 12 aksara, mengandungi huruf besar, huruf kecil, nombor, dan simbol.</p>
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="send_email" name="send_email" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" checked>
                </div>
                <div class="ml-3 text-sm">
                    <label for="send_email" class="font-medium text-gray-700">Hantar makluman Pendaftaran Akaun kepada pengguna?</label>
                </div>
            </div>

        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.pendaftaran-pmo.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Daftar</button>
        </div>
    </form>
</div>
@endsection
