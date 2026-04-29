<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tugas'    => Tugas::count(),
            'pending'        => Tugas::byStatus('pending')->count(),
            'in_progress'    => Tugas::byStatus('in_progress')->count(),
            'selesai'        => Tugas::byStatus('selesai')->count(),
            'total_teknisi'  => User::teknisi()->aktif()->count(),
        ];

        $tugasTerbaru = Tugas::with(['teknisi'])->latest()->take(5)->get();
        $tugasOverdue = Tugas::with(['teknisi'])
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->whereDate('deadline', '<', now())
            ->count();

        $teknisiAktif = User::teknisi()->aktif()
            ->withCount([
                'tugasDiterima as tugas_aktif_count' => fn($q) => $q->whereIn('status', ['pending', 'in_progress']),
            ])
            ->take(5)->get();

        return view('admin.dashboard', compact('stats', 'tugasTerbaru', 'tugasOverdue', 'teknisiAktif'));
    }
}
