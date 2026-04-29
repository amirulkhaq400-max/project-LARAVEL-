@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    @php
    $cards = [
        ['label'=>'Total Tugas',   'value'=>$stats['total_tugas'],   'color'=>'blue',   'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
        ['label'=>'Pending',       'value'=>$stats['pending'],       'color'=>'yellow', 'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label'=>'In Progress',   'value'=>$stats['in_progress'],   'color'=>'purple', 'icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
        ['label'=>'Selesai',       'value'=>$stats['selesai'],       'color'=>'green',  'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label'=>'Teknisi Aktif', 'value'=>$stats['total_teknisi'], 'color'=>'indigo', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0'],
    ];
    $colorMap = ['blue'=>'bg-blue-50 text-blue-600','yellow'=>'bg-yellow-50 text-yellow-600','purple'=>'bg-purple-50 text-purple-600','green'=>'bg-green-50 text-green-600','indigo'=>'bg-indigo-50 text-indigo-600'];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $card['label'] }}</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $card['value'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $colorMap[$card['color']] }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($tugasOverdue > 0)
<div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-5 py-4 flex items-center gap-3">
    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
    </svg>
    <p class="text-sm text-red-700">
        <strong>{{ $tugasOverdue }} tugas</strong> melewati deadline dan belum selesai.
        <a href="{{ route('admin.tugas.index', ['status'=>'in_progress']) }}" class="underline ml-1">Lihat sekarang →</a>
    </p>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Tugas Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Tugas Terbaru</h3>
            <a href="{{ route('admin.tugas.index') }}" class="text-sm text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($tugasTerbaru as $tugas)
            <div class="px-6 py-4 flex items-start gap-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $tugas->judul }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $tugas->kode_tugas }} •
                        {{ $tugas->teknisi ? $tugas->teknisi->name : 'Belum diassign' }}
                    </p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $tugas->badge_status }}">
                    {{ $tugas->label_status }}
                </span>
            </div>
            @empty
            <p class="px-6 py-8 text-center text-sm text-gray-400">Belum ada tugas</p>
            @endforelse
        </div>
    </div>

    {{-- Teknisi Aktif --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Teknisi Aktif</h3>
            <a href="{{ route('admin.users.index', ['role'=>'teknisi']) }}" class="text-sm text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($teknisiAktif as $t)
            <div class="px-6 py-4 flex items-center gap-3">
                <img src="{{ $t->avatar_url }}" class="w-9 h-9 rounded-full object-cover" alt="{{ $t->name }}">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800">{{ $t->name }}</p>
                    <p class="text-xs text-gray-400">{{ $t->keahlian ?? 'Teknisi Umum' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-700">{{ $t->tugas_aktif_count }}</p>
                    <p class="text-xs text-gray-400">tugas aktif</p>
                </div>
            </div>
            @empty
            <p class="px-6 py-8 text-center text-sm text-gray-400">Tidak ada teknisi</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
