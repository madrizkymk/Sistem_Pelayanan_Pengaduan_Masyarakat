<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">Daftar Pengaduan</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola pengaduan masyarakat dengan cepat dan responsif.</p>
      </div>
      <div class="flex items-center gap-2">
        <!-- page actions -->
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="kt-card-panel mb-6">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Filter Pengaduan</h3>
          <p class="mt-1 text-sm text-slate-500">Cari pengaduan berdasarkan kata kunci, status, atau kategori.</p>
        </div>
        <a href="{{ route('ketua.pengaduan.index') }}" class="kt-btn kt-btn-secondary">Reset filter</a>
      </div>
      <form method="GET" class="grid gap-4 sm:grid-cols-4 mt-4">
        <div>
          <label class="block text-sm font-medium text-slate-700">Cari</label>
          <input type="text" name="search" value="{{ old('search', $search) }}"
            placeholder="Nomor atau nama pelapor" class="kt-input" />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Status</label>
          <select name="status" class="kt-input">
            <option value="">Semua status</option>
            @foreach ($statuses as $row)
              <option value="{{ $row }}" @selected($status === $row)>{{ ucfirst($row) }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Kategori</label>
          <select name="kategori" class="kt-input">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $row)
              <option value="{{ $row }}" @selected($kategori === $row)>{{ $row }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex items-end">
          <button type="submit" class="kt-btn kt-btn-primary w-full">Cari</button>
        </div>
      </form>
    </div>

    <div class="kt-card-panel overflow-x-auto">
      <table class="kt-table">
        <thead>
          <tr>
            <th class="text-left">Nomor</th>
            <th class="text-left">Pelapor</th>
            <th class="text-left">Kategori</th>
            <th class="text-left">Judul</th>
            <th class="text-center">Status</th>
            <th class="text-center">Tanggal</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pengaduans as $pengaduan)
            <tr>
              <td>{{ $pengaduan->no_pengaduan }}</td>
              <td>{{ $pengaduan->pelapor->nama }}</td>
              <td>{{ $pengaduan->kategori }}</td>
              <td>{{ $pengaduan->judul }}</td>
              <td class="text-center">
                <span class="kt-badge status-{{ $pengaduan->status }}">
                  {{ ucfirst($pengaduan->status) }}
                </span>
              </td>
              <td class="text-center text-slate-500">{{ $pengaduan->created_at->format('d M Y') }}</td>
              <td class="text-center text-slate-800">
                <a href="{{ route('ketua.pengaduan.show', $pengaduan) }}" class="kt-btn kt-btn-ghost">Lihat</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-10">
                <div
                  class="flex flex-col items-center justify-center gap-3 rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M12 6a7 7 0 100 14 7 7 0 000-14z" />
                  </svg>
                  <p class="text-lg font-semibold text-slate-900">Tidak ada pengaduan.</p>
                  <p class="max-w-xl text-sm text-slate-500">Uji ulang pencarian atau hapus filter untuk melihat daftar
                    lengkap.</p>
                  <a href="{{ route('ketua.pengaduan.index') }}" class="kt-btn kt-btn-secondary mt-4">Reset filter</a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-6">
      {{ $pengaduans->links() }}
    </div>
  </div>
</x-app-layout>
