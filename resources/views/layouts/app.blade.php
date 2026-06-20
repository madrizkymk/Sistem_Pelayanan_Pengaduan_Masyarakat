<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Sistem') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-50 to-slate-100">
  <div class="app-container">
    <!-- Sidebar -->
    <aside class="app-sidebar">
      <div class="flex flex-col h-full">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-slate-200">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="w-8 h-8" />
            <span class="font-bold text-lg text-[var(--kt-primary)]">Pengaduan</span>
          </a>
        </div>

        <!-- Sidebar Menu -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
          @if (Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
              class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9M9 21h6a2 2 0 002-2V9l-7-4-7 4v10a2 2 0 002 2z">
                </path>
              </svg>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.pengaduan.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
              <span>Pengaduan</span>
            </a>
            <a href="{{ route('admin.laporan.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                </path>
              </svg>
              <span>Laporan</span>
            </a>
          @elseif (Auth::check() && Auth::user()->role === 'bidang')
            <a href="{{ route('bidang.dashboard') }}"
              class="sidebar-link {{ request()->routeIs('bidang.dashboard') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9M9 21h6a2 2 0 002-2V9l-7-4-7 4v10a2 2 0 002 2z">
                </path>
              </svg>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('bidang.pengaduan.index') }}"
              class="sidebar-link {{ request()->routeIs('bidang.pengaduan.*') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
              <span>Pengaduan Saya</span>
            </a>
          @elseif (Auth::check() && Auth::user()->role === 'ketua')
            <a href="{{ route('ketua.dashboard') }}"
              class="sidebar-link {{ request()->routeIs('ketua.dashboard') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9M9 21h6a2 2 0 002-2V9l-7-4-7 4v10a2 2 0 002 2z">
                </path>
              </svg>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('ketua.pengaduan.index') }}"
              class="sidebar-link {{ request()->routeIs('ketua.pengaduan.*') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
              <span>Semua Pengaduan</span>
            </a>
            <a href="{{ route('ketua.laporan.index') }}"
              class="sidebar-link {{ request()->routeIs('ketua.laporan.*') ? 'active' : '' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                </path>
              </svg>
              <span>Laporan</span>
            </a>
          @endif
        </nav>

        <!-- Sidebar Footer (User Menu) -->
        <div class="p-4 border-t border-slate-200">
          <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
              class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 focus:outline-none">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--kt-primary)] to-[var(--kt-secondary)]">
              </div>
              <div class="flex-1 min-w-0 text-left">
                <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 uppercase">{{ Auth::user()->role }}</p>
              </div>
            </button>

            <div x-show="open" x-cloak x-transition @click.away="open = false"
              class="absolute left-0 bottom-full mb-2 w-48 origin-bottom-left rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-black ring-opacity-5 z-20">
              <div class="py-1">
                <a href="{{ route('profile.edit') }}"
                  class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit"
                    class="w-full text-left block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900">Logout</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </aside>

    <div id="sidebar-backdrop" class="fixed inset-0 hidden bg-slate-900/50 z-40 md:hidden"></div>

    <!-- Main Content -->
    <main class="app-main">
      <!-- Topbar -->
      <header class="app-topbar">
        <div class="max-w-full mx-auto px-4 md:px-8 py-4 flex items-center justify-between">
          <div class="flex items-center gap-4 flex-1">
            <button id="sidebar-toggle" class="md:hidden p-2 hover:bg-slate-100 rounded-lg">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
              </svg>
            </button>
            @isset($header)
              <div class="flex-1 w-full">
                {{ $header }}
              </div>
            @endisset
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <div class="app-content">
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
        {{ $slot }}
      </div>
    </main>
  </div>

  <!-- Sidebar and component styles moved to resources/css/app.css -->

  <script>
    const sidebar = document.querySelector('.app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const sidebarToggle = document.getElementById('sidebar-toggle');

    sidebarToggle?.addEventListener('click', function() {
      sidebar?.classList.toggle('open');
      backdrop?.classList.toggle('hidden');
    });

    backdrop?.addEventListener('click', function() {
      sidebar?.classList.remove('open');
      backdrop.classList.add('hidden');
    });
  </script>
</body>

</html>
