@extends('layouts.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Detail Tugas')
@section('page-subtitle', $tugas->kode_tugas)

@section('content')
<div class="max-w-3xl space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $tugas->judul }}</h2>
                <p class="text-sm text-gray-400 mt-1 font-mono">{{ $tugas->kode_tugas }}</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $tugas->badge_prioritas }}">
                    {{ ucfirst($tugas->prioritas) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $tugas->badge_status }}">
                    {{ $tugas->label_status }}
                </span>
            </div>
        </div>

        <p class="text-sm text-gray-600 leading-relaxed mb-6">{{ $tugas->deskripsi }}</p>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Lokasi</p>
                <p class="font-medium text-gray-700">{{ $tugas->lokasi ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Deadline</p>
                <p class="font-medium {{ $tugas->isOverdue() ? 'text-red-600' : 'text-gray-700' }}">
                    {{ $tugas->deadline ? $tugas->deadline->format('d M Y') : '-' }}
                </p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Teknisi</p>
                <p class="font-medium text-gray-700">{{ $tugas->teknisi?->name ?? 'Belum diassign' }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Selesai</p>
                <p class="font-medium text-gray-700">{{ $tugas->selesai_at ? $tugas->selesai_at->format('d M Y H:i') : '-' }}</p>
            </div>
        </div>

        @if($tugas->catatan_teknisi)
        <div class="bg-green-50 rounded-xl p-4 border border-green-100 mb-4">
            <p class="text-xs font-semibold text-green-600 mb-1">📝 Catatan Teknisi</p>
            <p class="text-sm text-green-800">{{ $tugas->catatan_teknisi }}</p>
        </div>
        @endif

        {{-- Update Status --}}
        <div class="border-t border-gray-100 pt-4">
            <p class="text-sm font-medium text-gray-700 mb-3">Update Status</p>
            <form method="POST" action="{{ route('admin.tugas.updateStatus', $tugas) }}" class="flex gap-3 items-end flex-wrap">
                @csrf @method('PATCH')
                <div>
                    <select name="status" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="pending"     {{ $tugas->status=='pending'     ? 'selected':'' }}>Pending</option>
                        <option value="in_progress" {{ $tugas->status=='in_progress' ? 'selected':'' }}>In Progress</option>
                        <option value="selesai"     {{ $tugas->status=='selesai'     ? 'selected':'' }}>Selesai</option>
                        <option value="ditolak"     {{ $tugas->status=='ditolak'     ? 'selected':'' }}>Ditolak</option>
                    </select>
                </div>
                <input type="text" name="keterangan" placeholder="Keterangan (opsional)"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 flex-1">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-700 transition">
                    Update
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Riwayat Perubahan</h3>
        <div class="space-y-3">
            @forelse($tugas->riwayat as $r)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">{{ $r->user->name }}</span>
                        @if($r->status_lama) dari <strong>{{ $r->status_lama }}</strong> @endif
                        → <strong>{{ $r->status_baru }}</strong>
                    </p>
                    @if($r->keterangan) <p class="text-xs text-gray-400 mt-0.5">{{ $r->keterangan }}</p> @endif
                    <p class="text-xs text-gray-300 mt-0.5">{{ $r->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400">Belum ada riwayat</p>
            @endforelse
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('admin.tugas.edit', $tugas) }}"
           class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-700 transition">
            Edit Tugas
        </a>
        <a href="{{ route('admin.tugas.index') }}"
           class="px-5 py-2.5 text-sm text-gray-500 hover:text-gray-700 rounded-xl hover:bg-gray-100 transition">
            ← Kembali
        </a>
    </div>
</div>
@endsection
