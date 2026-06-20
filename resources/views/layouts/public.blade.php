<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Laravel') }} - Pengaduan</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen antialiased bg-[var(--kt-bg)] text-[var(--kt-text)]">
  <div class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
    <header class="kt-card p-6 mb-10 shadow-subtle">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="text-xs uppercase tracking-[0.3em] kt-muted">Karang Taruna Kampung Makasar</p>
          <h1 class="text-2xl font-semibold text-[var(--kt-primary)]">Sistem Pengaduan Masyarakat</h1>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <a href="{{ url('/pengaduan') }}" class="kt-btn kt-btn-primary">Kirim Pengaduan</a>
          <a href="{{ route('pengaduan.cek.form') }}" class="kt-btn kt-btn-ghost">Cek Status</a>
        </div>
      </div>
    </header>

    <main class="mx-auto w-full max-w-6xl">
      @if (session('success'))
        <div class="mb-6">
          <x-alert type="success" :message="session('success')" />
        </div>
      @endif
      @if (session('error'))
        <div class="mb-6">
          <x-alert type="error" :message="session('error')" />
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</body>

</html>
