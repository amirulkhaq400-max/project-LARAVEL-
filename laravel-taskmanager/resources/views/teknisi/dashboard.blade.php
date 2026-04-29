@extends('layouts.app')

@section('title', 'Dashboard Teknisi')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $cards = [
        ['label'=>'Total Tugas',  'value'=>$stats['total'],       'color'=>'blue',   'bg'=>'bg-blue-50',   'text'=>'text-blue-600'],
        ['label'=>'Pending',      'value'=>$stats['pending'],     'color'=>'yellow', 'bg'=>'bg-yellow-50', 'text'=>'text-yellow-600'],
        ['label'=>'In Progress',  'value'=>$stats['in_progress'], 'color'=>'purple', 'bg'=>'bg-purple-50', 'text'=>'text-purple-600'],
        ['label'=>'Selesai',      'value'=>$stats['selesai'],     'color'=>'green',  'bg'=>'bg-green-50',  'text'=>'text-green-600'],
    ];
    @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $c['label'] }}</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $c['value'] }}</p>
    </div>
    @endforeach
</div>

@if($tugasOverdue > 0)
<div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-5 py-4">
    <p class="text-sm text-red-700">⚠️ <strong>{{ $tugasOverdue }} tugas</strong> Anda melewati deadline.</p>
</div>
@endif

{{-- Tugas Terbaru --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Tugas Terbaru</h3>
        <a href="{{ route('teknisi.tugas.index') }}" class="text-sm text-blue-600 hover:underline">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($tugasTerbaru as $tugas)
        <div class="px-6 py-4 flex items-start justify-between gap-3">
            <div class="flex-1 min-w-0">
                <p class="font-medium text-gray-800 text-sm">{{ $tugas->judul }}</p>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $tugas->kode_tugas }} •
                    Deadline: {{ $tugas->deadline ? $tugas->deadline->format('d M Y') : '-' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $tugas->badge_status }}">
                    {{ $tugas->label_status }}
                </span>
                <a href="{{ route('teknisi.tugas.show', $tugas) }}"
                   class="text-xs text-blue-600 hover:underline">Detail →</a>
            </div>
        </div>
        @empty
        <p class="px-6 py-12 text-center text-gray-400 text-sm">Belum ada tugas yang diberikan</p>
        @endforelse
    </div>
</div>
@endsection
