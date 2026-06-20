<?php

namespace App\Http\Controllers\Bidang;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        $status = $request->query('status');

        $query = Pengaduan::with('pelapor')
            ->where('bidang_id', $user->id);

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

        $pengaduans = $query->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('bidang.pengaduan.index', [
            'pengaduans' => $pengaduans,
            'statuses' => Pengaduan::$statuses,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(Pengaduan $pengaduan)
    {
        $user = Auth::user();

        if ($pengaduan->bidang_id !== $user->id) {
            abort(403);
        }

        $pengaduan->load(['pelapor', 'tindakLanjuts.user']);

        return view('bidang.pengaduan.show', [
            'pengaduan' => $pengaduan,
            'fotoUrl' => $pengaduan->foto ? asset('storage/'.$pengaduan->foto) : null,
        ]);
    }

    public function storeTindakLanjut(Request $request, Pengaduan $pengaduan)
    {
        $user = Auth::user();

        if ($pengaduan->bidang_id !== $user->id) {
            abort(403);
        }

        if ($pengaduan->status === Pengaduan::STATUS_SELESAI) {
            return back()->withErrors(['status' => 'Pengaduan sudah selesai dan tidak dapat diperbarui.']);
        }

        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Pengaduan::STATUS_DIPROSES, Pengaduan::STATUS_SELESAI])],
        ]);

        // Define allowed transitions for Bidang actor
        $allowedTransitions = [
            Pengaduan::STATUS_DIVERIFIKASI => [
                Pengaduan::STATUS_DIPROSES,
            ],
            Pengaduan::STATUS_DIPROSES => [
                Pengaduan::STATUS_DIPROSES,
                Pengaduan::STATUS_SELESAI,
            ],
        ];

        $current = $pengaduan->status;
        $target = $data['status'];

        if (! isset($allowedTransitions[$current]) || ! in_array($target, $allowedTransitions[$current], true)) {
            return back()->withErrors(['status' => 'Transisi status tidak valid untuk pengaduan ini.']);
        }

        $tindakLanjut = TindakLanjut::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => $user->id,
            'catatan' => $data['catatan'],
            'status' => $target,
        ]);

        $pengaduan->status = $target;
        $pengaduan->save();

        return redirect()->route('bidang.pengaduan.show', $pengaduan)->with('success', 'Tindak lanjut berhasil disimpan.');
    }
}
