@extends('layouts.app')

@section('title', 'Manajemen Tugas')
@section('page-title', 'Manajemen Tugas')
@section('page-subtitle', 'Kelola semua penugasan teknisi')

@section('content')
{{-- Filter & Action Bar --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Tugas</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul atau kode tugas..."
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="pending"     {{ request('status')=='pending'     ? 'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected':'' }}>In Progress</option>
                <option value="selesai"     {{ request('status')=='selesai'     ? 'selected':'' }}>Selesai</option>
                <option value="ditolak"     {{ request('status')=='ditolak'     ? 'selected':'' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Teknisi</label>
            <select name="teknisi_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Teknisi</option>
                @foreach($teknisiList as $t)
                <option value="{{ $t->id }}" {{ request('teknisi_id')==$t->id ? 'selected':'' }}>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">Filter</button>
        <a href="{{ route('admin.tugas.index') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">Reset</a>

        <a href="{{ route('admin.tugas.create') }}"
           class="ml-auto bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Tugas
        </a>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kode</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Teknisi</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Prioritas</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deadline</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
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
                    @if($t->teknisi)
                        <div class="flex items-center gap-2">
                            <img src="{{ $t->teknisi->avatar_url }}" class="w-6 h-6 rounded-full object-cover" alt="">
                            <span class="text-gray-700">{{ $t->teknisi->name }}</span>
                        </div>
                    @else
                        <span class="text-gray-400 italic text-xs">Belum diassign</span>
                    @endif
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
                    @if($t->isOverdue()) <span class="text-xs">(Terlambat)</span> @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.tugas.show', $t) }}"
                           class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                        <a href="{{ route('admin.tugas.edit', $t) }}"
                           class="p-1.5 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.tugas.destroy', $t) }}"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                    Tidak ada tugas ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($tugas->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $tugas->links() }}
    </div>
    @endif
</div>
@endsection
