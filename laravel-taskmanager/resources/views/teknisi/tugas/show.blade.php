@extends('layouts.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Detail Tugas')
@section('page-subtitle', $tugas->kode_tugas)

@section('content')
<div class="max-w-3xl space-y-6">
    {{-- Header Card --}}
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

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Lokasi</p>
                <p class="font-medium text-gray-700">{{ $tugas->lokasi ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Deadline</p>
                <p class="font-medium {{ $tugas->isOverdue() ? 'text-red-600' : 'text-gray-700' }}">
                    {{ $tugas->deadline ? $tugas->deadline->format('d M Y') : '-' }}
                    @if($tugas->isOverdue()) <span class="text-xs">(Terlambat!)</span> @endif
                </p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Diberikan oleh</p>
                <p class="font-medium text-gray-700">{{ $tugas->admin->name }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-1">Mulai dikerjakan</p>
                <p class="font-medium text-gray-700">{{ $tugas->mulai_at ? $tugas->mulai_at->format('d M Y H:i') : '-' }}</p>
            </div>
        </div>

        @if($tugas->catatan_admin)
        <div class="mt-4 bg-blue-50 rounded-xl p-4 border border-blue-100">
            <p class="text-xs font-semibold text-blue-600 mb-1">📌 Catatan Admin</p>
            <p class="text-sm text-blue-800">{{ $tugas->catatan_admin }}</p>
        </div>
        @endif

        {{-- Tombol Aksi --}}
        <div class="mt-6 flex items-center gap-3">
            @if($tugas->status === 'pending')
                <form method="POST" action="{{ route('teknisi.tugas.mulai', $tugas) }}"
                      onsubmit="return confirm('Mulai mengerjakan tugas ini?')">
                    @csrf
                    <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2">
                        ▶ Mulai Kerjakan
                    </button>
                </form>
            @elseif($tugas->status === 'in_progress')
                <button onclick="document.getElementById('modalSelesai').classList.remove('hidden')"
                    class="bg-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-green-700 transition flex items-center gap-2">
                    ✅ Tandai Selesai
                </button>
            @endif
            <a href="{{ route('teknisi.tugas.index') }}"
               class="px-5 py-2.5 text-sm text-gray-500 hover:text-gray-700 rounded-xl hover:bg-gray-100 transition">
                ← Kembali
            </a>
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Riwayat Perubahan</h3>
        <div class="space-y-3">
            @forelse($tugas->riwayat as $r)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">{{ $r->user->name }}</span>
                        mengubah status
                        @if($r->status_lama) dari <strong>{{ $r->status_lama }}</strong> @endif
                        ke <strong>{{ $r->status_baru }}</strong>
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
</div>

{{-- Modal Selesai --}}
<div id="modalSelesai" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-semibold text-gray-800 mb-1">Tandai Tugas Selesai</h3>
        <p class="text-sm text-gray-500 mb-4">Berikan catatan hasil pekerjaan Anda.</p>
        <form method="POST" action="{{ route('teknisi.tugas.selesai', $tugas) }}">
            @csrf
            <textarea name="catatan_teknisi" rows="4" required
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 resize-none mb-4"
                placeholder="Tuliskan apa yang sudah dikerjakan..."></textarea>
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-green-600 text-white py-2.5 rounded-xl text-sm font-medium hover:bg-green-700 transition">
                    Konfirmasi Selesai
                </button>
                <button type="button" onclick="document.getElementById('modalSelesai').classList.add('hidden')"
                    class="px-5 py-2.5 text-sm text-gray-500 rounded-xl hover:bg-gray-100 transition">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
