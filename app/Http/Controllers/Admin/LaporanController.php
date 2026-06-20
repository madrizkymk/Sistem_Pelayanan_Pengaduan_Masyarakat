<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');
        $kategori = $request->query('kategori');

        $query = Pengaduan::with('pelapor');

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $total = (clone $query)->count();
        $totalDikirim = (clone $query)->where('status', Pengaduan::STATUS_DIKIRIM)->count();
        $totalDiverifikasi = (clone $query)->where('status', Pengaduan::STATUS_DIVERIFIKASI)->count();
        $totalDiproses = (clone $query)->where('status', Pengaduan::STATUS_DIPROSES)->count();
        $totalSelesai = (clone $query)->where('status', Pengaduan::STATUS_SELESAI)->count();
        $totalDitolak = (clone $query)->where('status', Pengaduan::STATUS_DITOLAK)->count();

        $pengaduans = (clone $query)->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.laporan.index', compact(
            'pengaduans',
            'startDate',
            'endDate',
            'status',
            'kategori',
            'total',
            'totalDikirim',
            'totalDiverifikasi',
            'totalDiproses',
            'totalSelesai',
            'totalDitolak'
        ));
    }

    public function pdf(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');
        $kategori = $request->query('kategori');

        $query = Pengaduan::with('pelapor');

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $total = (clone $query)->count();
        $totalDikirim = (clone $query)->where('status', Pengaduan::STATUS_DIKIRIM)->count();
        $totalDiverifikasi = (clone $query)->where('status', Pengaduan::STATUS_DIVERIFIKASI)->count();
        $totalDiproses = (clone $query)->where('status', Pengaduan::STATUS_DIPROSES)->count();
        $totalSelesai = (clone $query)->where('status', Pengaduan::STATUS_SELESAI)->count();
        $totalDitolak = (clone $query)->where('status', Pengaduan::STATUS_DITOLAK)->count();

        $pengaduans = (clone $query)->latest('created_at')->get();

        $periode = 'Semua Periode';

        if ($startDate && $endDate) {
            $periode = sprintf('%s s.d. %s', $startDate, $endDate);
        } elseif ($startDate) {
            $periode = 'Mulai '.$startDate;
        } elseif ($endDate) {
            $periode = 'Sampai '.$endDate;
        }

        $tanggalCetak = now()->format('d M Y H:i');

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'pengaduans',
            'periode',
            'tanggalCetak',
            'total',
            'totalDikirim',
            'totalDiverifikasi',
            'totalDiproses',
            'totalSelesai',
            'totalDitolak'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pengaduan.pdf');
    }
}
