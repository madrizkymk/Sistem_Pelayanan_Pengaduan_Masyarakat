<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pengaduan</h2>
        <p class="mt-1 text-sm text-gray-500">Lihat detail pengaduan tanpa mengubah data.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('ketua.pengaduan.index') }}" class="kt-btn kt-btn-ghost">Kembali</a>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid gap-6 lg:grid-cols-2">
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Data Pelapor</h3>
        <div class="mt-4 space-y-4 text-sm text-slate-700">
          <div>
            <p class="font-medium text-slate-900">Nama</p>
            <p>{{ $pengaduan->pelapor->nama }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">No HP</p>
            <p>{{ $pengaduan->pelapor->no_hp }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Alamat</p>
            <p>{{ $pengaduan->pelapor->alamat }}</p>
          </div>
        </div>
      </section>

      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Data Pengaduan</h3>
        <div class="mt-4 space-y-4 text-sm text-slate-700">
          <div>
            <p class="font-medium text-slate-900">Nomor Pengaduan</p>
            <p>{{ $pengaduan->no_pengaduan }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Kategori</p>
            <p>{{ $pengaduan->kategori }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Judul</p>
            <p>{{ $pengaduan->judul }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Deskripsi</p>
            <p class="whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Status</p>
            <p><span class="kt-badge status-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span></p>
          </div>
          <div>
            <p class="font-medium text-slate-900">Bidang Penanganan</p>
            <p>{{ $pengaduan->bidang?->name ?? 'Belum ditugaskan' }}</p>
          </div>
        </div>
      </section>
    </div>

    @if ($fotoUrl)
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Foto Pengaduan</h3>
        <div class="mt-4">
          <img src="{{ $fotoUrl }}" alt="Foto pengaduan" class="w-full rounded-xl object-cover shadow-sm" />
        </div>
      </section>
    @endif

    <section class="kt-card">
      <h3 class="text-lg font-semibold text-slate-900">Riwayat Tindak Lanjut</h3>
      <div class="mt-6 space-y-4">
        @forelse($pengaduan->tindakLanjuts as $tindakLanjut)
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
              <div>
                <p class="font-medium text-slate-900">{{ optional($tindakLanjut->user)->name ?? '-' }}</p>
                <p class="text-slate-500">{{ $tindakLanjut->created_at->format('d M Y H:i') }}</p>
              </div>
              <span class="kt-badge status-{{ $tindakLanjut->status }}">
                {{ ucfirst($tindakLanjut->status) }}
              </span>
            </div>
            <div class="mt-3 text-slate-700 whitespace-pre-line">{{ $tindakLanjut->catatan }}</div>
          </div>
        @empty
          <p class="text-sm text-slate-500">Belum ada tindak lanjut.</p>
        @endforelse
      </div>
    </section>
  </div>
</x-app-layout>
