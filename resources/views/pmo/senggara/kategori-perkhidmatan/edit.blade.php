@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI KATEGORI PERKHIDMATAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Kategori Perkhidmatan</h5>

    <form action="{{ route('pmo.senggara.kategori-perkhidmatan.update', $kategoriPerkhidmatan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <!-- Trek -->
            <div>
                <label for="trek" class="block text-sm font-medium text-gray-700">Trek</label>
                <input type="text" name="trek" id="trek" value="{{ old('trek', $kategoriPerkhidmatan->trek) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('trek')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Skop -->
            <div>
                <label for="skop" class="block text-sm font-medium text-gray-700">Skop</label>
                <input type="text" name="skop" id="skop" value="{{ old('skop', $kategoriPerkhidmatan->skop) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('skop')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="4" required
                          class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('keterangan', $kategoriPerkhidmatan->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.kategori-perkhidmatan.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kemaskini
            </button>
        </div>
    </form>
</div>
@endsection
