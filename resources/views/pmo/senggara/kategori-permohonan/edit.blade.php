@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI KATEGORI PERMOHONAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Kategori Permohonan</h5>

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

    {{-- PERBAIKAN: Menambahkan parameter $kategoriPermohonan->id ke dalam rute --}}
    <form action="{{ route('pmo.senggara.kategori-permohonan.update', $kategoriPermohonan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <!-- Kategori Permohonan -->
            <div>
                <label for="kategori_permohonan" class="block text-sm font-medium text-gray-700">Nama Kategori Permohonan</label>
                <input type="text" name="kategori_permohonan" id="kategori_permohonan" value="{{ old('kategori_permohonan', $kategoriPermohonan->kategori_permohonan) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
            </div>

            <!-- Takrifan -->
            <div>
                <label for="definisi" class="block text-sm font-medium text-gray-700">Takrifan / Definisi</label>
                <textarea name="definisi" id="definisi" rows="4" required
                          class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">{{ old('definisi', $kategoriPermohonan->definisi) }}</textarea>
            </div>

            <!-- Kaedah Pelaksanaan -->
            <div>
                <label for="kaedah_pelaksanaan" class="block text-sm font-medium text-gray-700">Kaedah Pelaksanaan</label>
                <input type="text" name="kaedah_pelaksanaan" id="kaedah_pelaksanaan" value="{{ old('kaedah_pelaksanaan', $kategoriPermohonan->kaedah_pelaksanaan) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.kategori-permohonan.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kemaskini
            </button>
        </div>
    </form>
</div>
@endsection

