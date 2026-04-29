<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, User};
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan      = $request->bulan ?? now()->format('m');
        $tahun      = $request->tahun ?? now()->format('Y');
        $teknisi_id = $request->teknisi_id;

        $query = Tugas::with(['teknisi', 'admin'])
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun);

        if ($teknisi_id) {
            $query->byTeknisi($teknisi_id);
        }

        $tugas = $query->get();

        // Statistik per status
        $rekap = [
            'pending'     => $tugas->where('status', 'pending')->count(),
            'in_progress' => $tugas->where('status', 'in_progress')->count(),
            'selesai'     => $tugas->where('status', 'selesai')->count(),
            'ditolak'     => $tugas->where('status', 'ditolak')->count(),
        ];

        // Rekap per teknisi
        $rekapTeknisi = User::teknisi()
            ->withCount([
                'tugasDiterima as total'   => fn($q) => $q->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun),
                'tugasDiterima as selesai' => fn($q) => $q->where('status', 'selesai')->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun),
            ])
            ->having('total', '>', 0)
            ->get();

        $teknisiList = User::teknisi()->aktif()->get();

        return view('admin.laporan.index', compact(
            'tugas', 'rekap', 'rekapTeknisi', 'teknisiList', 'bulan', 'tahun', 'teknisi_id'
        ));
    }
}
