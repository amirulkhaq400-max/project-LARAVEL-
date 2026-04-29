<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, RiwayatTugas, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with('admin')
            ->byTeknisi(Auth::id())
            ->latest();

        if ($request->status) {
            $query->byStatus($request->status);
        }

        $tugas = $query->paginate(10)->withQueryString();
        return view('teknisi.tugas.index', compact('tugas'));
    }

    public function show(Tugas $tugas)
    {
        // Pastikan hanya teknisi yang ditugaskan
        abort_if($tugas->teknisi_id !== Auth::id(), 403, 'Akses ditolak.');

        $tugas->load(['admin', 'riwayat.user']);
        return view('teknisi.tugas.show', compact('tugas'));
    }

    public function mulai(Tugas $tugas)
    {
        abort_if($tugas->teknisi_id !== Auth::id(), 403);
        abort_if($tugas->status !== 'pending', 400, 'Tugas tidak bisa dimulai.');

        $tugas->update([
            'status'   => 'in_progress',
            'mulai_at' => now(),
        ]);

        RiwayatTugas::create([
            'tugas_id'    => $tugas->id,
            'user_id'     => Auth::id(),
            'status_lama' => 'pending',
            'status_baru' => 'in_progress',
            'keterangan'  => 'Teknisi mulai mengerjakan tugas',
        ]);

        // Notifikasi ke admin
        Notifikasi::kirim(
            $tugas->admin_id,
            'Tugas Mulai Dikerjakan',
            "{$tugas->judul} mulai dikerjakan oleh " . Auth::user()->name,
            route('admin.tugas.show', $tugas->id)
        );

        return back()->with('success', 'Tugas berhasil dimulai.');
    }

    public function selesai(Request $request, Tugas $tugas)
    {
        abort_if($tugas->teknisi_id !== Auth::id(), 403);
        abort_if($tugas->status !== 'in_progress', 400, 'Tugas belum dalam proses.');

        $request->validate([
            'catatan_teknisi' => 'required|string',
        ]);

        $tugas->update([
            'status'           => 'selesai',
            'selesai_at'       => now(),
            'catatan_teknisi'  => $request->catatan_teknisi,
        ]);

        RiwayatTugas::create([
            'tugas_id'    => $tugas->id,
            'user_id'     => Auth::id(),
            'status_lama' => 'in_progress',
            'status_baru' => 'selesai',
            'keterangan'  => $request->catatan_teknisi,
        ]);

        Notifikasi::kirim(
            $tugas->admin_id,
            'Tugas Telah Selesai',
            "{$tugas->judul} telah diselesaikan oleh " . Auth::user()->name,
            route('admin.tugas.show', $tugas->id)
        );

        return redirect()->route('teknisi.tugas.index')
            ->with('success', 'Tugas berhasil ditandai selesai.');
    }
}
