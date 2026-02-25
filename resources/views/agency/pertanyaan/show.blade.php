@extends('layouts.app')

@section('header-title', 'MAKLUMBALAS PERTANYAAN / ADUAN')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berjaya!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="space-y-8">
        {{-- BAHAGIAN 1: BUTIRAN PERTANYAAN (YANG ANDA HANTAR) --}}
        <div class="p-5 border-2 border-black">
            <h4 class="text-xl font-bold mb-4">PERTANYAAN/ADUAN</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Kementerian</label>
                    {{-- Andaikan $pertanyaan->kementerian ialah ID, guna relasi --}}
                    <input type="text" value="{{ strtoupper($pertanyaan->kementerianRelasi->nama_kem ?? $pertanyaan->kementerian) }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Agensi</label>
                    {{-- Andaikan $pertanyaan->agensi ialah ID, guna relasi --}}
                    <input type="text" value="{{ strtoupper($pertanyaan->agensiRelasi->nama_agensi ?? $pertanyaan->agensi) }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Bahagian</label>
                    <input type="text" value="{{ $pertanyaan->bahagian }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">E-mel</label>
                    <input type="email" value="{{ $pertanyaan->emel }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">No. Tel. Pejabat</label>
                    <input type="text" value="{{ $pertanyaan->nopejabat }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                 <div>
                    <label class="block text-sm font-semibold text-gray-700">No. Tel. Bimbit</label>
                    <input type="text" value="{{ $pertanyaan->nobimbit }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                 <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Kategori</label>
                    <input type="text" value="{{ strtoupper($pertanyaan->jenis) }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Tajuk</label>
                    <input type="text" value="{{ $pertanyaan->tajuk }}" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Keterangan</label>
                    <textarea rows="3" class="mt-1 block w-full bg-gray-100 rounded-md" disabled>{{ $pertanyaan->butiran }}</textarea>
                </div>
                
                {{-- FIX: Guna Accessor 'fail_sokongan_url' dari Model SppPertanyaan --}}
                @if($pertanyaan->fileName)
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Dokumen Sokongan Pertanyaan/Aduan</label>
                    <a href="{{ $pertanyaan->fail_sokongan_url }}" target="_blank" class="text-blue-600 hover:underline">
                        {{ $pertanyaan->nama_fail_asal_sokongan ?? 'Lihat Dokumen' }}
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- BAHAGIAN 2: MAKLUMBALAS DARI PMO (DIBETULKAN) --}}
        <div class="p-5 border-2 border-black">
            <h4 class="text-xl font-bold mb-4">MAKLUMBALAS PMO</h4>
            <div class="space-y-6">
                
                {{-- Teks Maklumbalas --}}
                <div>
                    <label for="maklumbalas" class="block text-sm font-semibold text-gray-700">Maklumbalas</label>
                    
                    {{-- Guna $pertanyaan->status_enum (dari Accessor) untuk semak. 0 = BARU --}}
                    @if($pertanyaan->status_enum == 0)
                        <div class="mt-1 p-3 bg-gray-100 border rounded-md text-sm text-gray-500 min-h-[10rem]">
                            Pihak PMO belum memberikan maklumbalas.
                        </div>
                    @else
                        <div class="mt-1 p-3 bg-gray-50 border rounded-md text-sm text-gray-900 whitespace-pre-wrap min-h-[10rem]">
                            {{ $pertanyaan->maklumbalas ?? 'Tiada maklumbalas bertulis disediakan.' }}
                        </div>
                    @endif
                </div>

                {{-- Dokumen Sokongan (dari PMO) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Dokumen Sokongan Maklumbalas</label>
                    
                    {{-- Guna accessor 'fail_maklumbalas_url' dari Model SppPertanyaan --}}
                    @if($pertanyaan->fail_maklumbalas_url)
                        <a href="{{ $pertanyaan->fail_maklumbalas_url }}" target="_blank" class="text-blue-600 hover:underline">
                           {{-- Guna accessor 'nama_fail_asal_maklumbalas' --}}
                           {{ $pertanyaan->nama_fail_asal_maklumbalas ?? 'Lihat Dokumen Maklumbalas' }}
                        </a>
                    @else
                        <p class="text-sm text-gray-500 mt-1">Tiada dokumen dilampirkan oleh PMO.</p>
                    @endif
                </div>

            </div>
        </div>

        {{-- Butang Kembali --}}
        <div class="flex justify-center pt-4 mt-6 border-t">
            <a href="{{ route('agency.pertanyaan.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
