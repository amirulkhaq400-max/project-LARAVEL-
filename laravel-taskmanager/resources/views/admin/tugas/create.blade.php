@extends('layouts.app')

@section('title', 'Buat Tugas Baru')
@section('page-title', 'Buat Tugas Baru')
@section('page-subtitle', 'Isi detail penugasan untuk teknisi')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.tugas.store') }}" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-5">
            {{-- Judul --}}
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Tugas <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('judul') border-red-400 @enderror"
                    placeholder="Masukkan judul tugas...">
                @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="deskripsi" rows="4" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none @error('deskripsi') border-red-400 @enderror"
                    placeholder="Jelaskan detail pekerjaan yang perlu dilakukan...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Lokasi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ruang / Gedung / Alamat...">
            </div>

            {{-- Prioritas --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Prioritas <span class="text-red-500">*</span></label>
                <select name="prioritas" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="rendah"  {{ old('prioritas')=='rendah'  ? 'selected':'' }}>🟢 Rendah</option>
                    <option value="sedang"  {{ old('prioritas','sedang')=='sedang'  ? 'selected':'' }}>🔵 Sedang</option>
                    <option value="tinggi"  {{ old('prioritas')=='tinggi'  ? 'selected':'' }}>🟠 Tinggi</option>
                    <option value="urgent"  {{ old('prioritas')=='urgent'  ? 'selected':'' }}>🔴 Urgent</option>
                </select>
            </div>

            {{-- Assign Teknisi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Assign ke Teknisi</label>
                <select name="teknisi_id"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Teknisi --</option>
                    @foreach($teknisiList as $t)
                    <option value="{{ $t->id }}" {{ old('teknisi_id')==$t->id ? 'selected':'' }}>
                        {{ $t->name }} {{ $t->keahlian ? "({$t->keahlian})" : '' }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Deadline --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    min="{{ now()->addDay()->format('Y-m-d') }}">
                @error('deadline') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Lampiran --}}
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Lampiran (PDF / Gambar, maks 5MB)</label>
                <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            {{-- Catatan --}}
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan Admin</label>
                <textarea name="catatan_admin" rows="2"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                    placeholder="Catatan tambahan untuk teknisi...">{{ old('catatan_admin') }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition">
                Buat Tugas
            </button>
            <a href="{{ route('admin.tugas.index') }}"
               class="px-6 py-2.5 text-sm text-gray-500 hover:text-gray-700 rounded-xl hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
