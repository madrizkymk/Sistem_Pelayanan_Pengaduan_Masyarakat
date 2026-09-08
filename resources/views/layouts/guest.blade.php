<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Laravel') }} - Autentikasi</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen antialiased bg-gradient-to-br from-slate-50 via-white to-blue-50">
  <!-- Background Pattern -->
  <div class="fixed inset-0 z-[-10] overflow-hidden pointer-events-none" style="z-index:-10;" aria-hidden="true">
    <div
      class="absolute top-0 right-0 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse">
    </div>
    <div
      class="absolute -bottom-8 left-20 w-72 h-72 bg-red-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse animation-delay-2000">
    </div>
  </div>

  <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:px-6 sm:py-12">
    <!-- Header -->
    <div class="text-center mb-8 sm:mb-12">
      <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">Sistem Pengaduan Masyarakat</h1>
      <p class="text-sm text-slate-600">Aplikasi pengaduan publik — masuk untuk melanjutkan</p>
    </div>

    <!-- Auth Card -->
    <div class="w-full max-w-[560px] mx-auto">
      <div class="kt-card rounded-2xl shadow-lg overflow-hidden w-full">
        <div class="px-6 sm:px-8 py-8 sm:py-10">
          {{ $slot }}
        </div>
      </div>

      <!-- Area for auth views to push links under the card -->
      @stack('auth-footer')

      <!-- Footer Links -->
      <div class="mt-6 text-center text-sm text-slate-600">
        <p>
          <a href="/" class="text-blue-600 hover:text-blue-700 font-medium">← Kembali ke Halaman Utama</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>
