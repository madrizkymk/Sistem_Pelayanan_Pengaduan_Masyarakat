@extends('layouts.public')

@section('content')
  <div class="py-8">
    <main class="mx-auto max-w-6xl space-y-16">
      <section class="grid gap-10 lg:grid-cols-[1.45fr_1fr] lg:items-center">
        <div class="space-y-6">
          <span
            class="inline-flex rounded-full bg-slate-100 px-4 py-1.5 text-sm font-semibold uppercase tracking-[0.35em] text-slate-600">Pelayanan
            Masyarakat</span>
          <h1 class="text-5xl font-semibold tracking-tight text-[var(--kt-text)] sm:text-6xl">Ajukan pengaduan dan pantau
            tindak lanjut secara mudah, cepat, dan transparan.</h1>
          <p class="max-w-2xl text-lg leading-8 text-slate-600">Sistem Pengaduan Masyarakat menyediakan pengalaman
            pelaporan yang sederhana untuk warga, dengan tampilan yang ramah, proses yang jelas, dan status yang dapat
            dilihat kapan saja.</p>
          <div class="flex flex-col gap-4 sm:flex-row">
            <a href="{{ route('pengaduan.create') }}"
              class="kt-btn kt-btn-primary inline-flex min-w-[180px] justify-center">Buat Pengaduan</a>
            <a href="{{ route('pengaduan.cek.form') }}"
              class="kt-btn kt-btn-ghost inline-flex min-w-[180px] justify-center">Cek Status</a>
          </div>
          <div class="grid gap-4 sm:grid-cols-3">
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Cepat</p>
              <p class="mt-3 text-base font-semibold text-slate-900">Laporkan dalam langkah yang mudah dipahami.</p>
            </div>
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Terbuka</p>
              <p class="mt-3 text-base font-semibold text-slate-900">Lihat status pengaduan secara real-time.</p>
            </div>
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Terpercaya</p>
              <p class="mt-3 text-base font-semibold text-slate-900">Proses laporan dikelola oleh tim resmi desa.</p>
            </div>
          </div>
        </div>

        <div class="kt-card-hero">
          <div class="flex flex-col gap-4 rounded-3xl bg-slate-950 p-6 text-white sm:p-8">
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Statistik Pelanggan</p>
                <p class="mt-3 text-2xl font-semibold">Lebih dari {{ $totalPengaduan }} laporan dikelola</p>
              </div>
              <span class="kt-badge kt-badge-primary">Terpercaya</span>
            </div>
            <p class="text-sm leading-7 text-slate-300">Semua pengaduan terekam di satu sistem, sehingga warga tahu
              perkembangan dari proses verifikasi hingga penyelesaian.</p>
          </div>

          <div class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Total</p>
              <p class="mt-3 text-3xl font-semibold text-[var(--kt-text)]">{{ $totalPengaduan }}</p>
            </div>
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Selesai</p>
              <p class="mt-3 text-3xl font-semibold text-[var(--kt-secondary)]">{{ $totalSelesai }}</p>
            </div>
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Diproses</p>
              <p class="mt-3 text-3xl font-semibold text-[var(--kt-primary)]">{{ $totalDiproses }}</p>
            </div>
            <div class="feature-card">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Ditolak</p>
              <p class="mt-3 text-3xl font-semibold text-[var(--kt-accent)]">{{ $totalDitolak }}</p>
            </div>
          </div>
        </div>
      </section>

      <section class="grid gap-6 lg:grid-cols-3">
        <div class="feature-card">
          <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Akses Mudah</p>
          <h2 class="mt-4 text-xl font-semibold text-slate-900">Lapor lewat HP atau komputer</h2>
          <p class="mt-3 text-slate-600">Formulir dibuat sederhana agar setiap warga dapat melapor dengan cepat tanpa
            kebingungan.</p>
        </div>
        <div class="feature-card">
          <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Pantau Status</p>
          <h2 class="mt-4 text-xl font-semibold text-slate-900">Jangan lagi menunggu tanpa kabar</h2>
          <p class="mt-3 text-slate-600">Setiap pengaduan mendapat status jelas, sehingga warga tahu di tahap apa proses
            sedang berjalan.</p>
        </div>
        <div class="feature-card">
          <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Tindak Lanjut Terarah</p>
          <h2 class="mt-4 text-xl font-semibold text-slate-900">Tim resmi memproses laporan</h2>
          <p class="mt-3 text-slate-600">Pengaduan diteruskan ke bidang terkait untuk penanganan dengan prioritas yang
            tepat.</p>
        </div>
      </section>

      <section class="section-surface grid gap-6 lg:grid-cols-2">
        <div>
          <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Bagaimana cara kerjanya</p>
          <h2 class="mt-3 text-3xl font-semibold text-slate-900">Proses sederhana dalam empat langkah</h2>
          <p class="mt-4 text-slate-600">Ikuti alur yang dirancang khusus agar setiap pengaduan dapat ditangani dengan
            jelas dan dapat dipantau.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="feature-card">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">1. Isi laporan</p>
            <p class="mt-3 text-slate-700">Tulis detail kejadian, lokasi, dan lampirkan foto bila perlu.</p>
          </div>
          <div class="feature-card">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">2. Verifikasi</p>
            <p class="mt-3 text-slate-700">Admin memeriksa kelengkapan dan memastikan informasi dapat ditindaklanjuti.</p>
          </div>
          <div class="feature-card">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">3. Proses</p>
            <p class="mt-3 text-slate-700">Bidang terkait menangani laporan dan melakukan aksi yang diperlukan.</p>
          </div>
          <div class="feature-card">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">4. Selesai</p>
            <p class="mt-3 text-slate-700">Warga mendapatkan informasi akhir bahwa laporan telah ditutup.</p>
          </div>
        </div>
      </section>
    </main>
  </div>
@endsection
