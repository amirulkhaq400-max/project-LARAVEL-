@extends('layouts.app')

@section('title', 'Edit Tugas')
@section('page-title', 'Edit Tugas')
@section('page-subtitle', $tugas->kode_tugas)

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.tugas.update', $tugas) }}"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-2 gap-5">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Tugas <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $tugas->judul) }}" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="deskripsi" rows="4" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $tugas->lokasi) }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Prioritas <span class="text-red-500">*</span></label>
                <select name="prioritas" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="rendah" {{ old('prioritas', $tugas->prioritas)=='rendah' ? 'selected':'' }}>🟢 Rendah</option>
                    <option value="sedang" {{ old('prioritas', $tugas->prioritas)=='sedang' ? 'selected':'' }}>🔵 Sedang</option>
                    <option value="tinggi" {{ old('prioritas', $tugas->prioritas)=='tinggi' ? 'selected':'' }}>🟠 Tinggi</option>
                    <option value="urgent" {{ old('prioritas', $tugas->prioritas)=='urgent' ? 'selected':'' }}>🔴 Urgent</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Assign ke Teknisi</label>
                <select name="teknisi_id"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Teknisi --</option>
                    @foreach($teknisiList as $t)
                    <option value="{{ $t->id }}" {{ old('teknisi_id', $tugas->teknisi_id)==$t->id ? 'selected':'' }}>
                        {{ $t->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline', $tugas->deadline?->format('Y-m-d')) }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan Admin</label>
                <textarea name="catatan_admin" rows="2"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('catatan_admin', $tugas->catatan_admin) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.tugas.show', $tugas) }}"
               class="px-6 py-2.5 text-sm text-gray-500 hover:text-gray-700 rounded-xl hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
