{{-- FILE: resources/views/pertanyaan/create.blade.php --}}
@extends('layouts.app')

@section('header-title', 'PERTANYAAN / ADUAN BAHARU')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berjaya!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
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

    <form action="{{ route('agency.pertanyaan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-8">
            <!-- SECTION: Maklumat Pengguna -->
            <div>
                <h3 class="text-lg font-semibold border-b pb-2 mb-4">Maklumat Pengguna</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="bahagian" class="block text-sm font-medium text-gray-700">Bahagian <span class="text-red-500">*</span></label>
                        <input type="text" name="bahagian" id="bahagian" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm uppercase" required>
                    </div>
                    <div>
                        <label for="emel" class="block text-sm font-medium text-gray-700">E-mel <span class="text-red-500">*</span></label>
                        <input type="email" name="emel" id="emel" value="{{ Auth::guard('agensi')->user()->email }}" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" readonly>
                    </div>
                    <div>
                        <label for="nopejabat" class="block text-sm font-medium text-gray-700">No. Tel. Pejabat <span class="text-red-500">*</span></label>
                        <input type="text" name="nopejabat" id="nopejabat" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="nobimbit" class="block text-sm font-medium text-gray-700">No. Tel. Bimbit</label>
                        <input type="text" name="nobimbit" id="nobimbit" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>
            </div>

            <!-- SECTION: Maklumat Pertanyaan / Aduan -->
            <div x-data="fileUploadHandler()">
                <h3 class="text-lg font-semibold border-b pb-2 mb-4">Maklumat Pertanyaan / Aduan</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis <span class="text-red-500">*</span></label>
                        <div class="mt-2 flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="jenis" value="ADUAN" class="form-radio h-4 w-4 text-indigo-600" checked>
                                <span class="ml-2">Aduan</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="jenis" value="PERTANYAAN" class="form-radio h-4 w-4 text-indigo-600">
                                <span class="ml-2">Pertanyaan</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label for="tajuk" class="block text-sm font-medium text-gray-700">Tajuk <span class="text-red-500">*</span></label>
                        <input type="text" name="tajuk" id="tajuk" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm uppercase" required maxlength="255">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Muat Naik Dokumen Sokongan</label>
                        <p class="text-xs text-gray-500 mt-1 mb-2">Format *PDF/GIF/PNG/JPG/JPEG sahaja & saiz dokumen &lt;=10MB</p>
                        <div class="mt-1 flex rounded-md shadow-sm">
                            <button type="button" @click="$refs.fileInput.click()" class="relative cursor-pointer rounded-l-md border border-gray-300 bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                                <span>Pilih Fail</span>
                            </button>
                            <input x-ref="fileInput" id="uploadFile" name="uploadFile" type="file" class="sr-only" @change="handleFileSelect">
                            <div class="relative flex-1 items-center px-3 py-2 border border-l-0 border-gray-300 rounded-r-md bg-white">
                                <span class="text-sm text-gray-500 truncate" x-text="fileChosenText"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="butiran" class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea name="butiran" id="butiran" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm uppercase"></textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">Simpan</button>
                <a href="{{ url()->previous() }}" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Kembali</a>
            </div>
        </div>
    </form>
</div>

<script>
    function fileUploadHandler() {
        return {
            fileChosenText: 'No file chosen',
            handleFileSelect(event) {
                if (event.target.files.length > 0) {
                    this.fileChosenText = event.target.files[0].name;
                } else {
                    this.fileChosenText = 'No file chosen';
                }
            }
        }
    }
</script>
@endsection
