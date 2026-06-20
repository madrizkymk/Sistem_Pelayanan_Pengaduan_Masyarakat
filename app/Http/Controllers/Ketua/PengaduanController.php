<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $kategori = $request->query('kategori');

        $query = Pengaduan::with('pelapor');

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('no_pengaduan', 'like', "%{$search}%")
                    ->orWhereHas('pelapor', function ($query) use ($search) {
                        $query->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $pengaduans = $query->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('ketua.pengaduan.index', [
            'pengaduans' => $pengaduans,
            'statuses' => Pengaduan::$statuses,
            'kategoris' => Pengaduan::$kategoris,
            'search' => $search,
            'status' => $status,
            'kategori' => $kategori,
        ]);
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['pelapor', 'bidang', 'tindakLanjuts.user']);

        return view('ketua.pengaduan.show', [
            'pengaduan' => $pengaduan,
            'fotoUrl' => $pengaduan->foto ? asset('storage/'.$pengaduan->foto) : null,
        ]);
    }
}
