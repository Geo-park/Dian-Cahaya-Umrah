<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogPembelian;
use App\Models\Paket;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::where('is_admin', false)->count();

        $klikPerPaket = Paket::withCount('logPembelian')
            ->orderByDesc('log_pembelian_count')
            ->get()
            ->map(fn($p) => [
                'nama_paket' => $p->nama_paket,
                'total_klik' => $p->log_pembelian_count,
            ]);

        $logs = LogPembelian::with(['user', 'paket'])
            ->latest('waktu_klik')
            ->take(50)
            ->get()
            ->map(fn($log) => [
                'id'         => $log->id,
                'email'      => $log->user->email ?? '-',
                'no_hp'      => $log->user->no_hp ?? '-',
                'nama_paket' => $log->paket->nama_paket ?? '-',
                'waktu_klik' => $log->waktu_klik?->format('d/m/Y H:i'),
            ]);

        return Inertia::render('Admin/Dashboard', [
            'totalUser'    => $totalUser,
            'klikPerPaket' => $klikPerPaket,
            'logs'         => $logs,
        ]);
    }
}
