<nav x-data="{ open: false, userOpen: false }" class="bg-white sticky top-0 z-50 shadow-subtle">
  <!-- Primary Navigation Menu -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex">
        <!-- Logo -->
        <div class="shrink-0 flex items-center">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="block h-9 w-auto" />
            <span
              class="hidden ms-2 text-lg font-semibold text-[var(--kt-primary)]">{{ config('app.name', 'Sistem') }}</span>
          </a>
        </div>

        <!-- Navigation Links -->
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
          @if (Auth::check() && Auth::user()->role === 'admin')
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
              {{ __('Admin Dashboard') }}
            </x-nav-link>
            <x-nav-link :href="route('admin.pengaduan.index')" :active="request()->routeIs('admin.pengaduan.*')">
              {{ __('Pengaduan') }}
            </x-nav-link>
            <x-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')">
              {{ __('Laporan') }}
            </x-nav-link>
          @endif
          @if (Auth::check() && Auth::user()->role === 'bidang')
            <x-nav-link :href="route('bidang.dashboard')" :active="request()->routeIs('bidang.dashboard')">
              {{ __('Bidang Dashboard') }}
            </x-nav-link>
            <x-nav-link :href="route('bidang.pengaduan.index')" :active="request()->routeIs('bidang.pengaduan.*')">
              {{ __('Pengaduan') }}
            </x-nav-link>
          @endif
          @if (Auth::check() && Auth::user()->role === 'ketua')
            <x-nav-link :href="route('ketua.dashboard')" :active="request()->routeIs('ketua.dashboard')">
              {{ __('Ketua Dashboard') }}
            </x-nav-link>
            <x-nav-link :href="route('ketua.laporan.index')" :active="request()->routeIs('ketua.laporan.*')">
              {{ __('Laporan') }}
            </x-nav-link>
            <x-nav-link :href="route('ketua.pengaduan.index')" :active="request()->routeIs('ketua.pengaduan.*')">
              {{ __('Pengaduan') }}
            </x-nav-link>
          @endif
        </div>
      </div>

      <!-- Settings Dropdown -->
      <div class="hidden sm:flex sm:items-center sm:ms-6 relative" @click.away="userOpen = false">
        <button @click="userOpen = !userOpen"
          class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm leading-4 font-medium rounded-md text-[var(--kt-text)] bg-white hover:text-[var(--kt-primary)] hover:border-slate-300 focus:outline-none transition ease-in-out duration-150">
          @if (Auth::check())
            <span>{{ Auth::user()->name }}</span>
          @endif
          <svg class="ms-2 h-4 w-4 text-slate-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
            fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z"
              clip-rule="evenodd" />
          </svg>
        </button>

        <div x-show="userOpen" x-transition
          class="absolute right-0 mt-2 w-48 origin-top-right rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
          <div class="py-1">
            <a href="{{ route('profile.edit') }}"
              class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900">
              {{ __('Profile') }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit"
                class="w-full text-left block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900">
                {{ __('Log Out') }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Hamburger -->
      <div class="-me-2 flex items-center sm:hidden">
        <button @click="open = ! open"
          class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
          <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
              stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
              stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Responsive Navigation Menu -->
  <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
    <div class="pt-2 pb-3 space-y-1">
      @if (Auth::check() && Auth::user()->role === 'admin')
        <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
          {{ __('Admin Dashboard') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('admin.pengaduan.index')" :active="request()->routeIs('admin.pengaduan.*')">
          {{ __('Pengaduan') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')">
          {{ __('Laporan') }}
        </x-responsive-nav-link>
      @endif
      @if (Auth::check() && Auth::user()->role === 'bidang')
        <x-responsive-nav-link :href="route('bidang.dashboard')" :active="request()->routeIs('bidang.dashboard')">
          {{ __('Bidang Dashboard') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('bidang.pengaduan.index')" :active="request()->routeIs('bidang.pengaduan.*')">
          {{ __('Pengaduan') }}
        </x-responsive-nav-link>
      @endif
      @if (Auth::check() && Auth::user()->role === 'ketua')
        <x-responsive-nav-link :href="route('ketua.dashboard')" :active="request()->routeIs('ketua.dashboard')">
          {{ __('Ketua Dashboard') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('ketua.laporan.index')" :active="request()->routeIs('ketua.laporan.*')">
          {{ __('Laporan') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('ketua.pengaduan.index')" :active="request()->routeIs('ketua.pengaduan.*')">
          {{ __('Pengaduan') }}
        </x-responsive-nav-link>
      @endif
    </div>

    <!-- Responsive Settings Options -->
    <div class="pt-4 pb-1 border-t border-gray-200">
      <div class="px-4">
        @if (Auth::check())
          <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
        @endif
        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
      </div>

      <div class="mt-3 space-y-1">
        <x-responsive-nav-link :href="route('profile.edit')">
          {{ __('Profile') }}
        </x-responsive-nav-link>

        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}">
          @csrf

          <x-responsive-nav-link :href="route('logout')"
            onclick="event.preventDefault();
                                        this.closest('form').submit();">
            {{ __('Log Out') }}
          </x-responsive-nav-link>
        </form>
      </div>
    </div>
  </div>
</nav>
