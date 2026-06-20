<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Pengaduan</h2>
        <p class="mt-1 text-sm text-gray-500">Kelola pengaduan masyarakat dengan cepat dan responsif.</p>
      </div>
      <div class="flex items-center gap-2">
        <!-- page actions -->
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" class="grid gap-4 sm:grid-cols-4 mb-6">
      <div>
        <label class="block text-sm font-medium text-gray-700">Cari</label>
        <input type="text" name="search" value="{{ old('search', $search) }}" placeholder="Nomor atau nama pelapor"
          class="kt-input" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="kt-input">
          <option value="">Semua status</option>
          @foreach ($statuses as $row)
            <option value="{{ $row }}" @selected($status === $row)>{{ ucfirst($row) }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Kategori</label>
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
              <td class="px-4 py-4 text-slate-500" colspan="7">Belum ada pengaduan.</td>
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
