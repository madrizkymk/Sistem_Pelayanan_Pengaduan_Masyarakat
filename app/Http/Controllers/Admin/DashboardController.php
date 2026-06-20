<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengaduan = Pengaduan::count();
        $totalDikirim = Pengaduan::where('status', Pengaduan::STATUS_DIKIRIM)->count();
        $totalSelesai = Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count();
        $totalDiproses = Pengaduan::where('status', Pengaduan::STATUS_DIPROSES)->count();
        $totalDitolak = Pengaduan::where('status', Pengaduan::STATUS_DITOLAK)->count();
        $totalDiverifikasi = Pengaduan::where('status', Pengaduan::STATUS_DIVERIFIKASI)->count();

        $statusCounts = Pengaduan::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $categoryCounts = Pengaduan::selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        $months = collect(range(5, 0))->map(function ($offset) {
            return now()->subMonths($offset)->format('Y-m');
        })->toArray();

        $monthCounts = Pengaduan::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, count(*) as total")
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlyLabels = collect($months)->map(function ($month) {
            return now()->createFromFormat('Y-m', $month)->translatedFormat('M Y');
        })->toArray();

        $monthlyData = collect($months)->map(fn($month) => $monthCounts[$month] ?? 0)->toArray();

        $statusLabels = [
            Pengaduan::STATUS_DIKIRIM,
            Pengaduan::STATUS_DIVERIFIKASI,
            Pengaduan::STATUS_DIPROSES,
            Pengaduan::STATUS_SELESAI,
            Pengaduan::STATUS_DITOLAK,
        ];

        $statusData = collect($statusLabels)->map(fn($status) => $statusCounts[$status] ?? 0)->toArray();

        $categoryLabels = Pengaduan::$kategoris;
        $categoryData = collect($categoryLabels)->map(fn($kategori) => $categoryCounts[$kategori] ?? 0)->toArray();

        $latestPengaduans = Pengaduan::with(['pelapor', 'bidang', 'verifiedBy'])
            ->withCount(['tindakLanjuts', 'laporans'])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengaduan',
            'totalDikirim',
            'totalSelesai',
            'totalDiproses',
            'totalDitolak',
            'totalDiverifikasi',
            'statusLabels',
            'statusData',
            'categoryLabels',
            'categoryData',
            'monthlyLabels',
            'monthlyData',
            'latestPengaduans'
        ));
    }
}
