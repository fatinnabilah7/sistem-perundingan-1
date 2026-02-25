@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - TAMBAH KATEGORI PERMOHONAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Tambah Kategori Permohonan Baharu</h5>

    <form action="{{ route('pmo.senggara.kategori-permohonan.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <!-- Kategori Permohonan -->
            <div>
                <label for="kategori_permohonan" class="block text-sm font-medium text-gray-700">Nama Kategori Permohonan</label>
                <input type="text" name="kategori_permohonan" id="kategori_permohonan" value="{{ old('kategori_permohonan') }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('kategori_permohonan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Takrifan -->
            <div>
                <label for="definisi" class="block text-sm font-medium text-gray-700">Takrifan / Definisi</label>
                <textarea name="definisi" id="definisi" rows="4" required
                          class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('definisi') }}</textarea>
                @error('definisi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kaedah Pelaksanaan -->
            <div>
                <label for="kaedah_pelaksanaan" class="block text-sm font-medium text-gray-700">Kaedah Pelaksanaan</label>
                <input type="text" name="kaedah_pelaksanaan" id="kaedah_pelaksanaan" value="{{ old('kaedah_pelaksanaan') }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('kaedah_pelaksanaan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.kategori-permohonan.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
