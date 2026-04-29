<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\{Tugas, RiwayatTugas};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total'       => Tugas::byTeknisi($userId)->count(),
            'pending'     => Tugas::byTeknisi($userId)->byStatus('pending')->count(),
            'in_progress' => Tugas::byTeknisi($userId)->byStatus('in_progress')->count(),
            'selesai'     => Tugas::byTeknisi($userId)->byStatus('selesai')->count(),
        ];

        $tugasTerbaru = Tugas::with('admin')
            ->byTeknisi($userId)
            ->latest()
            ->take(5)
            ->get();

        $tugasOverdue = Tugas::byTeknisi($userId)
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->whereDate('deadline', '<', now())
            ->count();

        return view('teknisi.dashboard', compact('stats', 'tugasTerbaru', 'tugasOverdue'));
    }
}
