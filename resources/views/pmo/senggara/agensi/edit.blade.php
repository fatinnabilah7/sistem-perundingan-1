@extends('layouts.sidebar-pmo')

@section('header-title', 'SENGGARA REKOD - KEMASKINI AGENSI')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h5 class="text-xl font-semibold mb-4">Kemaskini Maklumat Agensi</h5>

    <form action="{{ route('pmo.senggara.agensi.update', $agensi->IDAgensi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">

            <!-- Kementerian -->
            <div>
                <label for="kod_kem" class="block text-sm font-medium text-gray-700">Kementerian</label>
                <select name="kod_kem" id="kod_kem" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="" disabled>-- SILA PILIH KEMENTERIAN --</option>
                    @foreach($kementerianList as $kementerian)
                        <option value="{{ $kementerian->kod_kem }}" {{ old('kod_kem', $agensi->kod_kem) == $kementerian->kod_kem ? 'selected' : '' }}>
                            {{ strtoupper($kementerian->nama_kem) }}
                        </option>
                    @endforeach
                </select>
                @error('kod_kem')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kod Agensi -->
            <div>
                <label for="kod_agensi" class="block text-sm font-medium text-gray-700">Kod Agensi</label>
                <input type="text" name="kod_agensi" id="kod_agensi" value="{{ old('kod_agensi', $agensi->kod_agensi) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
                @error('kod_agensi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Agensi -->
            <div>
                <label for="nama_agensi" class="block text-sm font-medium text-gray-700">Nama Penuh Agensi</label>
                <input type="text" name="nama_agensi" id="nama_agensi" value="{{ old('nama_agensi', $agensi->nama_agensi) }}" required
                       class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase">
                @error('nama_agensi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Tombol -->
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('pmo.senggara.agensi.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kemaskini
            </button>
        </div>
    </form>
</div>
@endsection
