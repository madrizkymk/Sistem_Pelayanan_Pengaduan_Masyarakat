<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total = Pengaduan::count();
        $dikirim = Pengaduan::where('status', Pengaduan::STATUS_DIKIRIM)->count();
        $diverifikasi = Pengaduan::where('status', Pengaduan::STATUS_DIVERIFIKASI)->count();
        $diproses = Pengaduan::where('status', Pengaduan::STATUS_DIPROSES)->count();
        $selesai = Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count();
        $ditolak = Pengaduan::where('status', Pengaduan::STATUS_DITOLAK)->count();

        $statusLabels = collect(Pengaduan::$statuses)->map(fn ($status) => ucfirst($status));
        $statusData = collect(Pengaduan::$statuses)->map(fn ($status) => Pengaduan::where('status', $status)->count());
        $kategoriLabels = collect(Pengaduan::$kategoris);
        $kategoriData = $kategoriLabels->map(fn ($kategori) => Pengaduan::where('kategori', $kategori)->count());

        // Statistik jumlah pengaduan per bidang (user.role = bidang)
        $bidangStats = User::where('role', User::ROLE_BIDANG)
            ->withCount('bidangPengaduans')
            ->orderByDesc('bidang_pengaduans_count')
            ->get();

        return view('ketua.dashboard', compact(
            'total',
            'dikirim',
            'diverifikasi',
            'diproses',
            'selesai',
            'ditolak',
            'statusLabels',
            'statusData',
            'kategoriLabels',
            'kategoriData',
            'bidangStats'
        ));
    }
}
