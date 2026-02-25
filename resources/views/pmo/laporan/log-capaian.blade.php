@extends('layouts.sidebar-pmo') {{-- (Atau layout anda yang betul) --}}

@section('header-title', 'LAPORAN - LOG CAPAIAN PENGGUNA')

@section('content')

{{-- Ini adalah kotak putih --}}
<div class="bg-white rounded-lg shadow-md p-6 border border-gray-300">

    <h3 class="text-lg font-semibold mb-4">Laporan Log Capaian Pengguna</h3>

    <form action="{{ route('pmo.log.index') }}" method="GET" class="mb-4">
        <div class="flex flex-wrap items-end gap-4">
            
            <div>
                <label for="tarikh_mula" class="block text-sm font-medium text-gray-700">Tarikh Mula:</label>
                <input type="text" name="tarikh_mula" id="tarikh_mula" 
                       placeholder="dd/mm/yyyy" 
                       value="{{ $input['tarikh_mula'] ?? '' }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div>
                <label for="tarikh_akhir" class="block text-sm font-medium text-gray-700">Tarikh Akhir:</label>
                <input type="text" name="tarikh_akhir" id="tarikh_akhir" 
                       placeholder="dd/mm/yyyy" 
                       value="{{ $input['tarikh_akhir'] ?? '' }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Saring
                </button>
                <a href="{{ route('pmo.log.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Set Semula
                </a>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="p-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tarikh & Masa
                    </th>
                    <th scope="col" class="p-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nama Pengguna
                    </th>
                    <th scope="col" class="p-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Aktiviti
                    </th>
                    <th scope="col" class="p-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Alamat IP
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">

                @forelse ($logs as $log)
                    <tr>
                        <td class="p-3 whitespace-nowrap text-sm text-gray-700">
                            {{ $log->created_at->format('d/m/Y h:i:s A') }}
                        </td>
                        <td class="p-3 whitespace-nowrap text-sm text-gray-900">
                            {{-- 'causer' adalah pengguna. 'name' adalah nama penuh dari jadual users --}}
                            {{ optional($log->causer)->name ?? 'Sistem / Tidak Diketahui' }}
                        </td>
                        <td class="p-3 text-sm text-gray-700">
                            {{ $log->description }}
                        </td>
                        <td class="p-3 whitespace-nowrap text-sm text-gray-700">
                            {{-- Ini bergantung kepada kod 'Listener' yang kita tambah sebelum ini --}}
                            {{ $log->properties->get('ip_address') ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-sm text-gray-500">
                            Tiada log ditemui berdasarkan kriteria yang dipilih.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>

</div>

{{-- Untuk 'Date Picker' jika anda menggunakannya --}}
@push('scripts')
<script>
    // Jika anda menggunakan flatpickr atau datepicker lain,
    // anda boleh 'initialize' di sini. Contoh:
    // flatpickr("#tarikh_mula", { dateFormat: "d/m/Y" });
    // flatpickr("#tarikh_akhir", { dateFormat: "d/m/Y" });
</script>
@endpush

@endsection