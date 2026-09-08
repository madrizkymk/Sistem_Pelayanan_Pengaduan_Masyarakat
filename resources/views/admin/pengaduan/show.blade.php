<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pengaduan</h2>
        <p class="mt-1 text-sm text-gray-500">Tinjau data pelapor dan verifikasi pengaduan.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.pengaduan.index') }}" class="kt-btn kt-btn-ghost">Kembali</a>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid gap-6 lg:grid-cols-2">
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Data Pelapor</h3>
        <div class="mt-4 space-y-4 text-sm text-slate-700">
          <div class="mb-2">
            <p class="font-medium text-slate-900">Nama</p>
            <p>{{ $pengaduan->pelapor->nama }}</p>
          </div>
          <div class="mb-2">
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
          <div class="mb-2">
            <p class="font-medium text-slate-900">Nomor Pengaduan</p>
            <p>{{ $pengaduan->no_pengaduan }}</p>
          </div>
          <div class="mb-2">
            <p class="font-medium text-slate-900">Kategori</p>
            <p>{{ $pengaduan->kategori }}</p>
          </div>
          <div class="mb-2">
            <p class="font-medium text-slate-900">Judul</p>
            <p>{{ $pengaduan->judul }}</p>
          </div>
          <div class="mb-2">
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
          @if ($pengaduan->catatan_admin)
            <div>
              <p class="font-medium text-slate-900">Catatan Admin</p>
              <p class="whitespace-pre-line">{{ $pengaduan->catatan_admin }}</p>
            </div>
          @endif
          @if ($pengaduan->bidang)
            <div>
              <p class="font-medium text-slate-900">Bidang</p>
              <p>{{ optional($pengaduan->bidang)->name ?? '-' }}</p>
            </div>
          @endif
        </div>
      </section>
    </div>

    @if ($fotoUrl)
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Foto Pengaduan</h3>
        <div class="mt-4">
          <img src="{{ $fotoUrl }}" alt="Foto Pengaduan" class="w-full rounded-xl object-cover shadow-sm" />
        </div>
      </section>
    @endif

    @if ($pengaduan->status === 'dikirim')
      <div class="grid gap-6 xl:grid-cols-2">
        <section class="kt-card">
          <h3 class="text-lg font-semibold text-slate-900">Verifikasi Pengaduan</h3>
          <p class="mt-1 text-sm text-slate-500">Pilih bidang sebelum menerima pengaduan.</p>
          <form action="{{ route('admin.pengaduan.verify', $pengaduan) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
              <label class="block text-sm font-medium text-gray-700">Pilih Bidang</label>
              <select name="bidang_id" class="kt-input">
                <option value="">Pilih bidang</option>
                @foreach ($bidangUsers as $bidang)
                  <option value="{{ $bidang->id }}" @selected(old('bidang_id') == $bidang->id)>{{ $bidang->name }}</option>
                @endforeach
              </select>
              @error('bidang_id')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
              @enderror
            </div>
            <button type="submit" class="kt-btn kt-btn-primary w-full">Terima</button>
          </form>
        </section>

        <section class="kt-card">
          <h3 class="text-lg font-semibold text-slate-900">Tolak Pengaduan</h3>
          <p class="mt-1 text-sm text-slate-500">Isi catatan admin karena penolakan wajib dicatat.</p>
          <form action="{{ route('admin.pengaduan.reject', $pengaduan) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
              <label class="block text-sm font-medium text-gray-700">Catatan Admin</label>
              <textarea name="catatan_admin" rows="4" class="kt-input">{{ old('catatan_admin') }}</textarea>
              @error('catatan_admin')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
              @enderror
            </div>
            <button type="submit" class="kt-btn kt-btn-danger w-full">Tolak</button>
          </form>
        </section>
      </div>
    @endif
  </div>
</x-app-layout>
