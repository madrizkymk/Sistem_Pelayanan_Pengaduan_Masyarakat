<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Pengaduan</h2>
        <p class="mt-1 text-sm text-gray-500">Tinjau dan cetak laporan pengaduan untuk level ketua.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('ketua.laporan.pdf', request()->query()) }}" class="kt-btn kt-btn-primary">
          Cetak PDF
        </a>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <form method="GET" class="grid gap-4 lg:grid-cols-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Awal</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="kt-input" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="kt-input" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="kt-input">
          <option value="">Semua status</option>
          @foreach (App\Models\Pengaduan::$statuses as $row)
            <option value="{{ $row }}" @selected($status === $row)>{{ ucfirst($row) }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Kategori</label>
        <select name="kategori" class="kt-input">
          <option value="">Semua kategori</option>
          @foreach (App\Models\Pengaduan::$kategoris as $row)
            <option value="{{ $row }}" @selected($kategori === $row)>{{ $row }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex items-end">
        <button type="submit" class="kt-btn kt-btn-primary w-full">Terapkan</button>
      </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6 text-center">
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Total</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $total }}</p>
      </div>
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Dikirim</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalDikirim }}</p>
      </div>
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diverifikasi</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalDiverifikasi }}</p>
      </div>
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diproses</p>
        <p class="mt-4 text-3xl font-semibold text-amber-600">{{ $totalDiproses }}</p>
      </div>
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Selesai</p>
        <p class="mt-4 text-3xl font-semibold text-emerald-600">{{ $totalSelesai }}</p>
      </div>
      <div class="kt-card-panel">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Ditolak</p>
        <p class="mt-4 text-3xl font-semibold text-rose-600">{{ $totalDitolak }}</p>
      </div>
    </div>

    <div class="kt-card-panel overflow-x-auto">
      <table class="kt-table">
        <thead class="bg-slate-50">
          <tr>
            <th class="border px-4 py-3 text-left font-semibold text-slate-600">Nomor Pengaduan</th>
            <th class="border px-4 py-3 text-left font-semibold text-slate-600">Nama Pelapor</th>
            <th class="border px-4 py-3 text-left font-semibold text-slate-600">Kategori</th>
            <th class="border px-4 py-3 text-left font-semibold text-slate-600">Judul</th>
            <th class="border px-4 py-3 text-center font-semibold text-slate-600">Status</th>
            <th class="border px-4 py-3 text-center font-semibold text-slate-600">Tanggal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 bg-white">
          @forelse($pengaduans as $pengaduan)
            <tr>
              <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->no_pengaduan }}</td>
              <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->pelapor->nama }}</td>
              <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->kategori }}</td>
              <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->judul }}</td>
              <td class="text-center">
                <span class="kt-badge status-{{ $pengaduan->status }}">
                  {{ ucfirst($pengaduan->status) }}
                </span>
              </td>
              <td class="border text-center px-4 py-4 text-slate-500">{{ $pengaduan->created_at->format('d M Y') }}
              </td>
            </tr>
          @empty
            <tr>
              <td class="px-4 py-4 text-slate-500" colspan="6">Belum ada pengaduan sesuai filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-6">
    {{ $pengaduans->links() }}
  </div>
  </div>
</x-app-layout>
