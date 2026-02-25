@extends('layouts.personel') {{-- or your specific personnel layout --}}

@section('content')
<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Personel</h1>
        <div class="bg-yellow-500 text-white px-6 py-3 rounded-xl shadow-lg">
            <span class="text-sm font-medium uppercase tracking-wider">Projek Dalam Tangan:</span>
            <span class="text-2xl font-bold ml-3">{{ $totalProjects }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Nama Projek</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Tindakan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($projects as $projek)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $projek->Prj_Nama }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="{{ route('personel.projek.show', $projek->IDPrj) }}" class="text-blue-600 hover:text-blue-900">Kemaskini Aktiviti</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-6 py-10 text-center text-gray-500 italic">Tiada projek ditugaskan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection