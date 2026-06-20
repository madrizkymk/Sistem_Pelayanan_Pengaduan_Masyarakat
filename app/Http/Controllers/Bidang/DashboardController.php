<?php

namespace App\Http\Controllers\Bidang;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $totalPengaduan = Pengaduan::where('bidang_id', $user->id)->count();
        $diproses = Pengaduan::where('bidang_id', $user->id)
            ->where('status', Pengaduan::STATUS_DIPROSES)
            ->count();
        $selesai = Pengaduan::where('bidang_id', $user->id)
            ->where('status', Pengaduan::STATUS_SELESAI)
            ->count();

        $latestPengaduans = Pengaduan::with('pelapor')
            ->where('bidang_id', $user->id)
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('bidang.dashboard', compact(
            'totalPengaduan',
            'diproses',
            'selesai',
            'latestPengaduans'
        ));
    }
}
