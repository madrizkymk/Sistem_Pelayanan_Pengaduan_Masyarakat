@extends('layouts.public')

@section('content')
  <div class="mx-auto max-w-3xl">
    <div class="kt-card p-8 text-center">
      <div class="mb-6">
        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Sukses</p>
        <h1 class="mt-3 text-2xl font-semibold text-slate-900">Pengaduan berhasil dikirim</h1>
        <p class="mt-2 text-sm text-slate-500">Simpan nomor di bawah ini untuk memantau status pelaporan Anda.</p>
      </div>

      <div class="mx-auto max-w-md rounded-[2rem] border border-slate-200 bg-slate-50 p-8 text-center">
        <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Nomor Pengaduan</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $pengaduan->no_pengaduan }}</p>
        <p class="mt-3 text-sm text-slate-700">Status saat ini: <span
            class="font-semibold text-slate-900">{{ ucfirst($pengaduan->status) }}</span></p>
      </div>

      <div class="mt-8 text-center space-y-3">
        <a href="{{ route('pengaduan.create') }}" class="kt-btn kt-btn-primary w-full sm:w-auto sm:px-10">Kirim Pengaduan
          Baru</a>
        <a href="{{ route('pengaduan.cek.form') }}" class="kt-btn kt-btn-secondary w-full sm:w-auto sm:px-10">Cek Status
          Pengaduan</a>
      </div>
    </div>
  </div>
@endsection
