@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan & Riwayat')
@section('page-subtitle', 'Rekap tugas per periode')

@section('content')
{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Bulan</label>
            <select name="bulan" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach(range(1,12) as $b)
                <option value="{{ $b }}" {{ $bulan==$b ? 'selected':'' }}>
                    {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
            <select name="tahun" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach(range(now()->year, now()->year-3) as $t)
                <option value="{{ $t }}" {{ $tahun==$t ? 'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Teknisi</label>
            <select name="teknisi_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Teknisi</option>
                @foreach($teknisiList as $t)
                <option value="{{ $t->id }}" {{ $teknisi_id==$t->id ? 'selected':'' }}>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">Tampilkan</button>
    </form>
</div>

{{-- Rekap Status --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
    $cards = [
        ['label'=>'Pending',     'value'=>$rekap['pending'],     'color'=>'yellow'],
        ['label'=>'In Progress', 'value'=>$rekap['in_progress'], 'color'=>'blue'],
        ['label'=>'Selesai',     'value'=>$rekap['selesai'],     'color'=>'green'],
        ['label'=>'Ditolak',     'value'=>$rekap['ditolak'],     'color'=>'red'],
    ];
    $colorMap = ['yellow'=>'bg-yellow-50 text-yellow-700','blue'=>'bg-blue-50 text-blue-700','green'=>'bg-green-50 text-green-700','red'=>'bg-red-50 text-red-700'];
    @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase">{{ $c['label'] }}</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $c['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Rekap Per Teknisi --}}
@if($rekapTeknisi->count() > 0)
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-semibold text-gray-800">Rekap Per Teknisi</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Teknisi</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total Tugas</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Selesai</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">% Selesai</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($rekapTeknisi as $t)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $t->avatar_url }}" class="w-8 h-8 rounded-full" alt="">
                        <div>
                            <p class="font-medium text-gray-800">{{ $t->name }}</p>
                            <p class="text-xs text-gray-400">{{ $t->keahlian ?? '-' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 font-medium text-gray-700">{{ $t->total }}</td>
                <td class="px-6 py-4 font-medium text-green-600">{{ $t->selesai }}</td>
                <td class="px-6 py-4">
                    @php $persen = $t->total > 0 ? round(($t->selesai / $t->total) * 100) : 0; @endphp
                    <div class="flex items-center gap-2">
                        <div class="w-24 bg-gray-100 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $persen }}%"></div>
                        </div>
                        <span class="text-xs text-gray-600">{{ $persen }}%</span>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Tabel Tugas --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-semibold text-gray-800">Detail Tugas ({{ $tugas->count() }} tugas)</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Teknisi</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Selesai</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($tugas as $t)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $t->kode_tugas }}</td>
                <td class="px-6 py-4 font-medium text-gray-800">{{ Str::limit($t->judul, 40) }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $t->teknisi?->name ?? '-' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $t->badge_status }}">
                        {{ $t->label_status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $t->selesai_at ? $t->selesai_at->format('d M Y') : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">Tidak ada data tugas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
