<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengaduanRequest;
use App\Models\Pelapor;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\DB;

class PengaduanController extends Controller
{
    public function create()
    {
        return view('pengaduan.create', [
            'kategoris' => Pengaduan::$kategoris,
        ]);
    }

    public function store(StorePengaduanRequest $request)
    {
        $validated = $request->validated();

        $pengaduan = DB::transaction(function () use ($validated, $request) {
            $pelapor = Pelapor::create([
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ]);

            $fotoPath = $request->file('foto') ? $request->file('foto')->store('pengaduan', 'public') : null;

            return Pengaduan::create([
                'pelapor_id' => $pelapor->id,
                'no_pengaduan' => $this->generateNomorPengaduan(),
                'kategori' => $validated['kategori'],
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'],
                'foto' => $fotoPath,
                'status' => Pengaduan::STATUS_DIKIRIM,
            ]);
        });

        return view('pengaduan.success', compact('pengaduan'));
    }

    protected function generateNomorPengaduan(): string
    {
        $date = now()->format('Ymd');
        $prefix = "PGN-{$date}-";
        $lastNumber = Pengaduan::where('no_pengaduan', 'like', "{$prefix}%")
            ->latest('id')
            ->value('no_pengaduan');

        $sequence = 1;
        if ($lastNumber) {
            $sequence = (int) str_replace($prefix, '', $lastNumber) + 1;
        }

        return sprintf('%s%04d', $prefix, $sequence);
    }

    public function cekForm()
    {
        return view('pengaduan.check');
    }

    public function cekStatus()
    {
        $data = request()->validate([
            'nomor_pengaduan' => ['required', 'string'],
        ]);

        $no = $data['nomor_pengaduan'];

        $pengaduan = Pengaduan::with(['pelapor', 'tindakLanjuts'])
            ->where('no_pengaduan', $no)
            ->first();

        if (! $pengaduan) {
            return view('pengaduan.check', ['notFound' => true, 'nomor' => $no]);
        }

        $tindakLanjuts = $pengaduan->tindakLanjuts()->orderByDesc('created_at')->get();

        return view('pengaduan.check', compact('pengaduan', 'tindakLanjuts'));
    }
}
