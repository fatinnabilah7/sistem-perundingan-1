@extends('layouts.sidebar-pmo')

@section('header-title', 'KEMASKINI STATUS PROJEK')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Paparan Ralat --}}
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            <ul class="list-disc list-inside text-sm font-bold uppercase">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md border border-gray-300 overflow-hidden">
        <div class="bg-indigo-900 px-6 py-4">
            <h3 class="text-lg font-bold text-white uppercase tracking-widest">Borang Kemaskini</h3>
        </div>

        <form action="{{ route('pmo.senggara.status-projek.update', $status->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_status" class="block text-sm font-black text-gray-700 uppercase mb-2">Nama Status Projek <span class="text-red-500">*</span></label>
                <input type="text" 
                       name="nama_status" 
                       id="nama_status" 
                       value="{{ old('nama_status', $status->nama_status) }}" 
                       class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base font-bold uppercase" 
                       required>
                <p class="mt-1 text-xs text-gray-500 italic font-medium">Contoh: DALAM PELAKSANAAN, SELESAI, TANGGUH</p>
            </div>

            <div class="flex items-center justify-center space-x-4 pt-4 border-t">
                <a href="{{ route('pmo.senggara.status-projek.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 border border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition-all">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition-all active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection