@extends('layouts.app')

@section('title', 'Tugas Saya')
@section('page-title', 'Tugas Saya')
@section('page-subtitle', 'Daftar semua tugas yang diberikan kepada Anda')

@section('content')
{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="pending"     {{ request('status')=='pending'     ? 'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected':'' }}>In Progress</option>
                <option value="selesai"     {{ request('status')=='selesai'     ? 'selected':'' }}>Selesai</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">Filter</button>
        <a href="{{ route('teknisi.tugas.index') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">Reset</a>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Prioritas</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Deadline</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($tugas as $t)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $t->kode_tugas }}</td>
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($t->judul, 40) }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $t->lokasi ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium capitalize {{ $t->badge_prioritas }}">
                        {{ $t->prioritas }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $t->badge_status }}">
                        {{ $t->label_status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm {{ $t->isOverdue() ? 'text-red-500 font-medium' : 'text-gray-600' }}">
                    {{ $t->deadline ? $t->deadline->format('d M Y') : '-' }}
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('teknisi.tugas.show', $t) }}"
                       class="px-3 py-1.5 text-xs text-blue-600 hover:bg-blue-50 rounded-lg transition border border-blue-200">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                    Belum ada tugas yang diberikan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($tugas->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $tugas->links() }}</div>
    @endif
</div>
@endsection
