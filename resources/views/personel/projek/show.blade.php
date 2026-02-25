@extends('layouts.personel')

@section('title', 'Kemaskini Aktiviti')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('personel.dashboard') }}" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $projek->Prj_Nama }}</h2>
        <p class="text-sm text-gray-500 uppercase tracking-wider">{{ $projek->NamaAgensi }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h3 class="font-bold text-lg mb-4 border-b pb-2">Rekod Aktiviti Baru</h3>
<form action="{{ route('personel.projek.storeAktiviti') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id_projek" value="{{ $projek->IDPrj }}">
    
    <div class="mb-4">
        <label class="block text-sm font-bold text-gray-700 mb-2">Tarikh Kemaskini</label>
        <input type="date" name="tarikh_kemaskini" value="{{ date('Y-m-d') }}" class="w-full p-3 border rounded-lg" required>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Aktiviti</label>
        <textarea name="deskripsi_aktiviti" rows="4" class="w-full p-3 border rounded-lg" placeholder="Nyatakan kemajuan projek..." required></textarea>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-bold text-gray-700 mb-2">Lampiran (Opsional)</label>
        <input type="file" name="fail_lampiran" class="w-full text-sm text-gray-500 ...">
    </div>

    <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-6 rounded-lg">
        SIMPAN AKTIVITI
    </button>
</form>
    </div>
<div class="space-y-4">
    <h3 class="font-bold text-gray-600 uppercase text-sm tracking-widest">Log Aktiviti Terdahulu</h3>
    @forelse($logs as $log)
        <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
            <div class="flex justify-between items-start mb-2">
                <span class="text-xs font-bold text-blue-600 uppercase">
                    {{ \Carbon\Carbon::parse($log->tarikh_kemaskini)->format('d M Y') }}
                </span>
                <span class="text-xs text-gray-400 italic">Oleh: {{ $log->personnel->NamaPer }}</span>
            </div>
            <p class="text-gray-700 text-sm leading-relaxed mb-3">{{ $log->deskripsi_aktiviti }}</p>

            {{-- New: Display Attachment Link --}}
            @if($log->fail_lampiran)
                <div class="mt-2 pt-2 border-t border-gray-200">
                    <a href="{{ asset('storage/aktiviti/' . $log->fail_lampiran) }}" 
                       target="_blank" 
                       class="inline-flex items-center text-xs font-bold text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded">
                        <i class="fas fa-paperclip mr-1"></i> LIHAT LAMPIRAN
                    </a>
                </div>
            @endif
        </div>
    @empty
        <p class="text-center text-gray-400 italic py-4">Belum ada log aktiviti untuk projek ini.</p>
    @endforelse
</div>
@endsection