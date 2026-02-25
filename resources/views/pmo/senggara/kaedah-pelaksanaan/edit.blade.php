@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI KAEDAH PELAKSANAAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Kaedah Pelaksanaan</h5>

    <form action="{{ route('pmo.senggara.kaedah-pelaksanaan.update', $kaedahPelaksanaan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <!-- Kaedah Pelaksanaan -->
            <div>
                <label for="Kaedah_Plksnaan" class="block text-sm font-medium text-gray-700">Nama Kaedah Pelaksanaan</label>
                <input type="text" name="Kaedah_Plksnaan" id="Kaedah_Plksnaan" value="{{ old('Kaedah_Plksnaan', $kaedahPelaksanaan->Kaedah_Plksnaan) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('Kaedah_Plksnaan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div>
                <label for="Keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                <textarea name="Keterangan" id="Keterangan" rows="4" required
                          class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('Keterangan', $kaedahPelaksanaan->Keterangan) }}</textarea>
                @error('Keterangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.kaedah-pelaksanaan.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kemaskini
            </button>
        </div>
    </form>
</div>
@endsection
