<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, User, RiwayatTugas, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with(['teknisi', 'admin'])->latest();

        if ($request->status) {
            $query->byStatus($request->status);
        }
        if ($request->teknisi_id) {
            $query->byTeknisi($request->teknisi_id);
        }
        if ($request->prioritas) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_tugas', 'like', '%' . $request->search . '%');
            });
        }

        $tugas     = $query->paginate(10)->withQueryString();
        $teknisiList = User::teknisi()->aktif()->get();

        return view('admin.tugas.index', compact('tugas', 'teknisiList'));
    }

    public function create()
    {
        $teknisiList = User::teknisi()->aktif()->get();
        return view('admin.tugas.create', compact('teknisiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'lokasi'         => 'nullable|string|max:255',
            'prioritas'      => 'required|in:rendah,sedang,tinggi,urgent',
            'teknisi_id'     => 'nullable|exists:users,id',
            'deadline'       => 'nullable|date|after:today',
            'catatan_admin'  => 'nullable|string',
            'lampiran'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('lampiran')) {
            $validated['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        $validated['admin_id'] = Auth::id();
        $tugas = Tugas::create($validated);

        // Catat riwayat
        RiwayatTugas::create([
            'tugas_id'    => $tugas->id,
            'user_id'     => Auth::id(),
            'status_lama' => null,
            'status_baru' => 'pending',
            'keterangan'  => 'Tugas dibuat oleh admin',
        ]);

        // Kirim notifikasi ke teknisi jika sudah di-assign
        if ($tugas->teknisi_id) {
            Notifikasi::kirim(
                $tugas->teknisi_id,
                'Tugas Baru Diterima',
                "Anda mendapat tugas baru: {$tugas->judul}",
                route('teknisi.tugas.show', $tugas->id)
            );
        }

        return redirect()->route('admin.tugas.index')
            ->with('success', "Tugas {$tugas->kode_tugas} berhasil dibuat.");
    }

    public function show(Tugas $tugas)
    {
        $tugas->load(['teknisi', 'admin', 'riwayat.user']);
        return view('admin.tugas.show', compact('tugas'));
    }

    public function edit(Tugas $tugas)
    {
        $teknisiList = User::teknisi()->aktif()->get();
        return view('admin.tugas.edit', compact('tugas', 'teknisiList'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        $validated = $request->validate([
            'judul'         => 'required|string|max:255',
            'deskripsi'     => 'required|string',
            'lokasi'        => 'nullable|string|max:255',
            'prioritas'     => 'required|in:rendah,sedang,tinggi,urgent',
            'teknisi_id'    => 'nullable|exists:users,id',
            'deadline'      => 'nullable|date',
            'catatan_admin' => 'nullable|string',
        ]);

        $teknisiLama = $tugas->teknisi_id;
        $tugas->update($validated);

        // Notifikasi teknisi baru jika berubah
        if ($validated['teknisi_id'] && $validated['teknisi_id'] != $teknisiLama) {
            Notifikasi::kirim(
                $validated['teknisi_id'],
                'Tugas Baru Diterima',
                "Anda mendapat tugas: {$tugas->judul}",
                route('teknisi.tugas.show', $tugas->id)
            );
        }

        return redirect()->route('admin.tugas.show', $tugas)
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $kode = $tugas->kode_tugas;
        $tugas->delete();

        return redirect()->route('admin.tugas.index')
            ->with('success', "Tugas {$kode} berhasil dihapus.");
    }

    public function updateStatus(Request $request, Tugas $tugas)
    {
        $request->validate([
            'status'     => 'required|in:pending,in_progress,selesai,ditolak',
            'keterangan' => 'nullable|string',
        ]);

        $statusLama = $tugas->status;
        $tugas->update(['status' => $request->status]);

        RiwayatTugas::create([
            'tugas_id'    => $tugas->id,
            'user_id'     => Auth::id(),
            'status_lama' => $statusLama,
            'status_baru' => $request->status,
            'keterangan'  => $request->keterangan ?? 'Status diubah oleh admin',
        ]);

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }
}
