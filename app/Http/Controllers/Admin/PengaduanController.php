<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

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

        $pengaduans = $query->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengaduan.index', [
            'pengaduans' => $pengaduans,
            'statuses' => Pengaduan::$statuses,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['pelapor', 'bidang', 'verifiedBy']);

        return view('admin.pengaduan.show', [
            'pengaduan' => $pengaduan,
            'bidangUsers' => User::where('role', User::ROLE_BIDANG)->orderBy('name')->get(),
            'fotoUrl' => $pengaduan->foto ? Storage::url($pengaduan->foto) : null,
        ]);
    }

    public function verify(Request $request, Pengaduan $pengaduan)
    {
        if ($pengaduan->status !== Pengaduan::STATUS_DIKIRIM) {
            return back()->withErrors(['status' => 'Pengaduan hanya dapat diverifikasi dari status dikirim.']);
        }

        $data = $request->validate([
            'bidang_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', User::ROLE_BIDANG);
                }),
            ],
        ]);

        $pengaduan->status = Pengaduan::STATUS_DIVERIFIKASI;
        $pengaduan->bidang_id = $data['bidang_id'];
        $pengaduan->verified_by = Auth::id();
        $pengaduan->verified_at = now();
        $pengaduan->catatan_admin = null;
        $pengaduan->save();

        return redirect()->route('admin.pengaduan.show', $pengaduan)->with('success', 'Pengaduan berhasil diverifikasi dan ditugaskan ke bidang.');
    }

    public function reject(Request $request, Pengaduan $pengaduan)
    {
        if ($pengaduan->status !== Pengaduan::STATUS_DIKIRIM) {
            return back()->withErrors(['status' => 'Pengaduan hanya dapat ditolak dari status dikirim.']);
        }

        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:2000'],
        ]);

        $pengaduan->status = Pengaduan::STATUS_DITOLAK;
        $pengaduan->verified_by = Auth::id();
        $pengaduan->verified_at = now();
        $pengaduan->catatan_admin = $data['catatan_admin'];
        $pengaduan->bidang_id = null;
        $pengaduan->save();

        return redirect()->route('admin.pengaduan.show', $pengaduan)->with('success', 'Pengaduan berhasil ditolak.');
    }
}
