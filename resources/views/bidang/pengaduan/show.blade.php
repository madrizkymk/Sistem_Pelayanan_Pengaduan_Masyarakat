<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pengaduan</h2>
        <p class="mt-1 text-sm text-gray-500">Tinjau data pelapor dan verifikasi pengaduan.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('bidang.pengaduan.index') }}" class="kt-btn kt-btn-ghost">Kembali</a>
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
            <p>
              <span class="kt-badge status-{{ $pengaduan->status }}">
                {{ ucfirst($pengaduan->status) }}
              </span>
            </p>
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
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Riwayat Tindak Lanjut</h3>
          <p class="mt-1 text-sm text-slate-500">Catatan interaksi dan status bidang.</p>
        </div>
      </div>

      <div class="mt-6 space-y-4">
        @forelse($pengaduan->tindakLanjuts as $tindakLanjut)
          <div class="kt-card-panel">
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

    @if ($pengaduan->status !== 'selesai')
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Tambah Tindak Lanjut</h3>
        <form action="{{ route('bidang.pengaduan.tindak-lanjut', $pengaduan) }}" method="POST" class="mt-6 space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea name="catatan" rows="4" class="kt-input">{{ old('catatan') }}</textarea>
            @error('catatan')
              <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="kt-input">
              <option value="">Pilih status</option>
              <option value="diproses" @selected(old('status') === 'diproses')>Diproses</option>
              <option value="selesai" @selected(old('status') === 'selesai')>Selesai</option>
            </select>
            @error('status')
              <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit" class="kt-btn kt-btn-primary w-full">
            Simpan Tindak Lanjut
          </button>
        </form>
      </section>
    @endif
  </div>
</x-app-layout>
