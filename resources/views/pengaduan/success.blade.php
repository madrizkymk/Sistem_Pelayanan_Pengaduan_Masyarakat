@extends('layouts.public')

@section('content')
  <div class="mx-auto max-w-3xl space-y-6">
    <div class="kt-card p-8 text-center">
      <div class="mb-4">
        <h1 class="text-2xl font-semibold text-[var(--kt-primary)]">Terima kasih!</h1>
        <p class="mt-2 text-sm kt-muted">Pengaduan Anda telah dikirim. Simpan nomor pengaduan untuk melacak status.</p>
      </div>

      <div class="mt-4 kt-card-panel">
        <div class="mb-2 kt-muted text-sm">Nomor Pengaduan</div>
        <div class="mb-4 kt-card-panel p-4 text-lg font-semibold text-[var(--kt-text)] shadow-sm">
          {{ $pengaduan->no_pengaduan }}</div>

        <div class="mb-2 kt-muted text-sm">Status Saat Ini</div>
        <div class="kt-card-panel p-4 text-base font-medium text-[var(--kt-text)] shadow-sm">
          {{ ucfirst($pengaduan->status) }}</div>
      </div>

      <div class="mt-6 text-center">
        <a href="{{ route('pengaduan.create') }}" class="kt-btn kt-btn-primary">Kirim Pengaduan Baru</a>
      </div>
    </div>
  </div>
@endsection
