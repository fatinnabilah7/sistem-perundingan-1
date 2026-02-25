@extends('layouts.sidebar-pmo')

@section('header-title', 'PERTANYAAN / ADUAN - LIHAT DETAIL')

@section('content')

{{-- Bahagian 1: Butiran Aduan (Tidak Boleh Diubah) --}}
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h5 class="text-xl font-semibold">Detail Pertanyaan / Aduan</h5>
        <a href="{{ route('pmo.pertanyaan-aduan.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
            Kembali ke Senarai
        </a>
    </div>

    <div class="border-t border-gray-200">
        <dl class="divide-y divide-gray-200">
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Jenis</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->jenis }}</dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    {{-- FIX: Semak status == 0 --}}
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pertanyaan_aduan->status == 0 ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                        {{-- FIX: Papar teks berdasarkan status 0 --}}
                        {{ $pertanyaan_aduan->status == 0 ? 'BARU' : 'TELAH DIJAWAB' }}
                    </span>
                </dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Tarikh Dihantar</dt>
                {{-- FIX: Paksa 'parse' string tarikh menggunakan Carbon --}}
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->tarikh ? \Carbon\Carbon::parse($pertanyaan_aduan->tarikh)->format('d/m/Y H:i A') : '-' }}</dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Kementerian</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->kementerianRelasi->nama_kem ?? $pertanyaan_aduan->kementerian }}</dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Agensi</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->agensiRelasi->nama_agensi ?? $pertanyaan_aduan->agensi }}</dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Bahagian</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->bahagian }}</dd>
            </div>
             <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Emel Penghantar</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->emel }}</dd>
            </div>
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">No. Tel. Pejabat</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->nopejabat }}</dd>
            </div>
            @if($pertanyaan_aduan->nobimbit)
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">No. Tel. Bimbit</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->nobimbit }}</dd>
            </div>
            @endif
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Tajuk</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $pertanyaan_aduan->tajuk }}</dd>
            </div>
            @if($pertanyaan_aduan->butiran)
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 whitespace-pre-wrap">{{ $pertanyaan_aduan->butiran }}</dd>
            </div>
            @endif
            
            @if($pertanyaan_aduan->fileName) 
            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-gray-500">Dokumen Sokongan</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <a href="{{ $pertanyaan_aduan->fail_sokongan_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                        {{ $pertanyaan_aduan->nama_fail_asal_sokongan ?? 'Lihat Dokumen' }}
                    </a>
                </dd>
            </div>
            @endif
        </dl>
    </div>
</div>

{{-- Bahagian 2: Borang Maklumbalas PMO (Boleh Diubah) --}}
<div class="bg-white rounded-lg shadow-md p-6 mt-6">
    <h5 class="text-xl font-semibold mb-4">Maklumbalas PMO</h5>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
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

    <form action="{{ route('pmo.pertanyaan-aduan.update', $pertanyaan_aduan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 

        <div class="space-y-6">
            {{-- Maklumbalas --}}
            <div>
                <label for="maklumbalas" class="block text-sm font-medium text-gray-700">Maklumbalas <span class="text-red-600">*</span></label>
                {{-- FIX: Semak status != 0 --}}
                <textarea id="maklumbalas" name="maklumbalas" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm @if($pertanyaan_aduan->status != 0) bg-gray-100 @endif" 
                    @if($pertanyaan_aduan->status != 0) disabled @endif
                >{{ old('maklumbalas', $pertanyaan_aduan->maklumbalas) }}</textarea>
                @error('maklumbalas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Muat Naik Fail Maklumbalas --}}
            <div>
                <label for="fail_maklumbalas" class="block text-sm font-medium text-gray-700">Muat Naik Dokumen Maklumbalas</label>
                
                @if($pertanyaan_aduan->fileName2)
                    <div class="mt-2 text-sm">
                        <p>Fail sedia ada: 
                            <a href="{{ $pertanyaan_aduan->fail_maklumbalas_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                {{ $pertanyaan_aduan->nama_fail_asal_maklumbalas ?? 'Lihat Fail Maklumbalas' }}
                            </a>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Memuat naik fail baru akan menggantikan fail sedia ada.</p>
                    </div>
                @endif
                
                {{-- FIX: Semak status != 0 --}}
                <input type="file" id="fail_maklumbalas" name="fail_maklumbalas" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    @if($pertanyaan_aduan->status != 0) disabled @endif>
                <p class="mt-1 text-xs text-gray-500">Format: PDF, GIF, PNG, JPG, JPEG. Saiz maks: 10MB.</p>
                @error('fail_maklumbalas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Tombol --}}
            {{-- FIX: Semak status == 0 --}}
            @if($pertanyaan_aduan->status == 0)
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        Simpan dan Tandakan Selesai
                    </button>
                </div>
            @else
                <p class="text-sm text-gray-600 text-right font-medium">Pertanyaan ini telah dijawab.</p>
            @endif
        </div>
    </form>
</div>

{{-- Bahagian 3: Jadikan FAQ (BARU) --}}
{{-- Hanya papar jika soalan TELAH DIJAWAB (status != 0) --}}
@if($pertanyaan_aduan->status != 0)
<div class="bg-white rounded-lg shadow-md p-6 mt-6">
    <h5 class="text-xl font-semibold mb-4">Status FAQ</h5>
    <p class="text-sm text-gray-600 mb-4">
        @if($pertanyaan_aduan->is_faq)
            Pertanyaan ini sedang dipaparkan di halaman FAQ. Klik butang di bawah untuk menyahsiarkannya.
        @else
            Pertanyaan ini telah dijawab tetapi belum dipaparkan di halaman FAQ. Klik butang di bawah untuk memaparkannya.
        @endif
    </p>
    
    <form action="{{ route('pmo.pertanyaan-aduan.toggleFaq', $pertanyaan_aduan->id) }}" method="POST">
        @csrf
        {{-- Kita guna POST di sini seperti yang ditakrifkan dalam routes/web.php --}}
        
        <div class="flex justify-end">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white 
                @if($pertanyaan_aduan->is_faq) 
                    bg-gray-600 hover:bg-gray-700
                @else 
                    bg-green-600 hover:bg-green-700 
                @endif
            ">
                @if($pertanyaan_aduan->is_faq)
                    Nyahsiar dari FAQ (Tukar ke "Tidak")
                @else
                    Papar di FAQ (Tukar ke "Ya")
                @endif
            </button>
        </div>
    </form>
</div>
@endif

@endsection

