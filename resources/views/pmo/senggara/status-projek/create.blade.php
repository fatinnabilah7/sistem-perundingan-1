{{-- resources/views/admin/status-projek/create.blade.php --}}
@extends('layouts.sidebar-pmo')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4 uppercase">Tambah Status Projek Baru</h2>
    
    <form action="{{ route('pmo.senggara.status-projek.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama Status</label>
            <input type="text" name="nama_status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>
        
        <div class="flex justify-end gap-2">
            <a href="{{ route('pmo.senggara.status-projek.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Batal</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection