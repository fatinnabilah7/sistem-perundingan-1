@extends('layouts.sidebar-pmo')

@section('header-title', 'KEMASKINI IMPAK')

@section('content')


<form action="{{ route('pmo.senggara.impak.update', $impak->id) }}" method="POST" class="p-8 space-y-6">
    @csrf
    @method('PUT')

    <div>
        <label for="keterangan_impak" class="block text-sm font-black text-gray-700 uppercase mb-2">Keterangan Impak <span class="text-red-500">*</span></label>
        <input type="text" 
               name="keterangan_impak" 
               id="keterangan_impak" 
               value="{{ old('keterangan_impak', $impak->keterangan_impak) }}" 
               class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 text-base font-bold uppercase" 
               required>
    </div>

    <div class="flex items-center justify-center space-x-4 pt-4 border-t">
        <a href="{{ route('pmo.senggara.impak.index') }}" class="px-6 py-3 bg-gray-100 rounded-lg font-bold text-xs uppercase">Batal</a>
        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-bold text-xs uppercase shadow-lg">Simpan Perubahan</button>
    </div>
</form>
@endsection