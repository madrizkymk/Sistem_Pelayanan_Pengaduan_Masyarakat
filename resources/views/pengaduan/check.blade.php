@extends('layouts.public')

@section('content')
  <div class="mx-auto max-w-3xl space-y-6">
    <div class="kt-card p-8">
      <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Cek Status Pengaduan</h1>
        <p class="mt-2 text-sm text-slate-500">Masukkan nomor pengaduan untuk melihat status dan riwayat tindak lanjut.</p>
      </div>

      @if (session('message'))
        <div class="mb-4 rounded-xl bg-yellow-50 border border-yellow-200 p-3 text-sm text-yellow-700">
          {{ session('message') }}</div>
      @endif

      <form action="{{ route('pengaduan.cek.status') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label for="nomor_pengaduan" class="block text-sm font-medium text-slate-700">Nomor Pengaduan</label>
          <input type="text" name="nomor_pengaduan" id="nomor_pengaduan"
            value="{{ old('nomor_pengaduan', isset($nomor) ? $nomor : '') }}" class="kt-input mt-2"
            placeholder="PGN-20260618-0001" required>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
          <button type="submit" class="flex-1 kt-btn kt-btn-primary">Cari</button>
          <a href="{{ route('pengaduan.create') }}" class="flex-1 kt-btn kt-btn-ghost text-center">Kirim Pengaduan</a>
        </div>
      </form>

      @if (isset($notFound) && $notFound)
        <div class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-slate-400" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M12 6a7 7 0 100 14 7 7 0 000-14z" />
          </svg>
          <h3 class="mt-4 text-lg font-semibold text-slate-900">Nomor tidak ditemukan</h3>
          <p class="mt-2 text-sm text-slate-500">Periksa kembali nomor pengaduan atau kirim pengaduan baru jika belum
            memiliki nomor.</p>
          <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ route('pengaduan.create') }}" class="kt-btn kt-btn-primary w-full sm:w-auto">Kirim Pengaduan
              Baru</a>
            <a href="{{ route('pengaduan.cek.form') }}" class="kt-btn kt-btn-secondary w-full sm:w-auto">Cek Lagi</a>
          </div>
        </div>
      @endif

      @if (isset($pengaduan))
        <div class="mt-6 space-y-4">
          <div class="kt-card-panel">
            <div class="text-sm text-slate-500">Nomor Pengaduan</div>
            <div class="mt-1 font-semibold text-slate-900">{{ $pengaduan->no_pengaduan }}</div>

            <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
              <div>
                <div class="text-sm text-slate-500">Nama Pelapor</div>
                <div class="mt-1 font-medium text-slate-900">{{ $pengaduan->pelapor->nama }}</div>
              </div>

              <div>
                <div class="text-sm text-slate-500">Kategori</div>
                <div class="mt-1 font-medium text-slate-900">{{ $pengaduan->kategori }}</div>
              </div>

              <div class="sm:col-span-2">
                <div class="text-sm text-slate-500">Judul</div>
                <div class="mt-1 font-medium text-slate-900">{{ $pengaduan->judul }}</div>
              </div>

              <div>
                <div class="text-sm text-slate-500">Status</div>
                <div class="mt-1 font-medium text-slate-900">
                  <span class="kt-badge status-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span>
                </div>
              </div>

              <div>
                <div class="text-sm text-slate-500">Dikirim pada</div>
                <div class="mt-1 font-medium text-slate-900">{{ $pengaduan->created_at->format('d M Y H:i') }}</div>
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-slate-900">Riwayat Tindak Lanjut</h3>
            @if ($tindakLanjuts->isEmpty())
              <div class="mt-3 rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center text-sm text-slate-700">
                <p class="font-semibold text-slate-900">Belum ada tindak lanjut</p>
                <p class="mt-2 text-slate-500">Laporan ini belum memiliki pembaruan tindak lanjut saat ini.</p>
              </div>
            @else
              <ul class="mt-3 space-y-3">
                @foreach ($tindakLanjuts as $t)
                  <li class="kt-card-panel">
                    <div class="flex items-start justify-between">
                      <div>
                        <div class="text-sm kt-muted">{{ $t->created_at->format('d M Y H:i') }}</div>
                        <div class="mt-1 font-medium text-[var(--kt-text)]">{{ $t->catatan }}</div>
                        @if ($t->user)
                          <div class="mt-2 text-sm kt-muted">Ditangani oleh: {{ optional($t->user)->name ?? '-' }}</div>
                        @endif
                      </div>
                      <div class="ml-4">
                        <span class="kt-badge status-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                      </div>
                    </div>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
