@extends('layouts.sidebar-pmo')

@section('header-title', 'DAFTAR IMPAK BARU')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Paparan Ralat Validasi --}}
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <div class="flex items-center mb-1">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <p class="font-black text-xs uppercase tracking-widest">Sila betulkan ralat berikut:</p>
            </div>
            <ul class="list-disc list-inside text-xs font-bold uppercase ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md border border-gray-300 overflow-hidden">
        <div class="bg-indigo-900 px-6 py-4 flex items-center">
            <svg class="w-5 h-5 text-indigo-300 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <h3 class="text-lg font-bold text-white uppercase tracking-widest">Borang Tambah Impak Projek</h3>
        </div>

        <form action="{{ route('pmo.senggara.impak.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            <div>
                <label for="keterangan_impak" class="block text-sm font-black text-gray-700 uppercase mb-2">Keterangan Impak <span class="text-red-500">*</span></label>
                <textarea 
                    name="keterangan_impak" 
                    id="keterangan_impak" 
                    rows="4" 
                    class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base font-bold uppercase" 
                    placeholder="CONTOH: MENINGKATKAN KUALITI PERKHIDMATAN DIGITAL KERAJAAN"
                    required>{{ old('keterangan_impak') }}</textarea>
                <p class="mt-2 text-[10px] text-gray-500 italic font-medium uppercase tracking-tight">
                    * Sila pastikan keterangan impak adalah jelas dan padat.
                </p>
            </div>

            <div class="flex items-center justify-center space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('pmo.senggara.impak.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 border border-gray-300 rounded-lg font-black text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition-all">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-8 py-3 bg-indigo-600 border border-transparent rounded-lg font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition-all transform active:scale-95">
                    Simpan Rekod
                </button>
            </div>
        </form>
    </div>
</div>
@endsection