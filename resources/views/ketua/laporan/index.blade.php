<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">Laporan Pengaduan</h2>
        <p class="mt-1 text-sm text-slate-500">Tinjau dan cetak laporan pengaduan untuk level ketua.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('ketua.laporan.pdf', request()->query()) }}" class="kt-btn kt-btn-primary">
          Cetak PDF
        </a>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="kt-card-panel mb-6">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Filter Laporan</h3>
          <p class="mt-1 text-sm text-slate-500">Sesuaikan rentang dan kategori untuk laporan level ketua.</p>
        </div>
        <a href="{{ route('ketua.laporan.index') }}" class="kt-btn kt-btn-secondary">Reset filter</a>
      </div>
      <form method="GET" class="grid gap-4 lg:grid-cols-4 mt-4">
        <div>
          <label class="block text-sm font-medium text-slate-700">Tanggal Awal</label>
          <input type="date" name="start_date" value="{{ $startDate }}" class="kt-input" />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Tanggal Akhir</label>
          <input type="date" name="end_date" value="{{ $endDate }}" class="kt-input" />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Status</label>
          <select name="status" class="kt-input">
            <option value="">Semua status</option>
            @foreach (App\Models\Pengaduan::$statuses as $row)
              <option value="{{ $row }}" @selected($status === $row)>{{ ucfirst($row) }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Kategori</label>
          <select name="kategori" class="kt-input">
            <option value="">Semua kategori</option>
            @foreach (App\Models\Pengaduan::$kategoris as $row)
              <option value="{{ $row }}" @selected($kategori === $row)>{{ $row }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex items-end lg:col-span-4">
          <button type="submit" class="kt-btn kt-btn-primary w-full">Terapkan</button>
        </div>
      </form>
    </div>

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

    <section class="kt-card-panel">
      <div class="flex items-center justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Hasil Laporan</h3>
          <p class="mt-1 text-sm text-slate-500">Tabel data laporan berdasarkan filter Anda.</p>
        </div>
      </div>

      <div class="overflow-x-auto mt-6">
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
                <td colspan="6" class="px-4 py-10">
                  <div
                    class="flex flex-col items-center justify-center gap-3 rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-400" fill="none"
                      viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m-7 8h10a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2z" />
                    </svg>
                    <p class="text-lg font-semibold text-slate-900">Tidak ada laporan ditemukan</p>
                    <p class="max-w-xl text-sm text-slate-500">Coba sesuaikan filter atau atur ulang untuk mendapatkan
                      data lain.</p>
                    <a href="{{ route('ketua.laporan.index') }}" class="kt-btn kt-btn-secondary mt-4">Reset filter</a>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="mt-6">
    {{ $pengaduans->links() }}
  </div>
  </div>
</x-app-layout>
