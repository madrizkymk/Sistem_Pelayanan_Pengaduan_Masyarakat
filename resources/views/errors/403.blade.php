@extends('layouts.public')

@section('content')
  <div class="rounded-[2rem] bg-white p-8 shadow-2xl ring-1 ring-slate-200">
    <div class="text-center">
      <p class="text-sm font-semibold uppercase tracking-[0.3em] text-rose-600">Akses Ditolak</p>
      <h1 class="mt-4 text-4xl font-semibold text-slate-900">403</h1>
      <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">Anda tidak memiliki izin untuk membuka halaman ini.
        Silakan kembali ke beranda atau hubungi admin jika Anda yakin ini sebuah kesalahan.</p>
      <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
        <a href="{{ url('/') }}"
          class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Kembali
          ke Beranda</a>
      </div>
    </div>
  </div>
@endsection
