<x-guest-layout>
  <!-- Page Title -->
  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900 mb-1">Masuk</h2>
    <p class="text-slate-600 text-sm">Masukkan email dan kata sandi Anda</p>
  </div>

  <!-- Session Status -->
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

    <div>
      <x-input-label for="email" :value="__('Email Address')" />
      <x-text-input id="email" class="kt-input mt-2" type="email" name="email" :value="old('email')" required
        autofocus autocomplete="username" placeholder="nama@email.com" />
      <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
    </div>

    <div>
      <x-input-label for="password" :value="__('Password')" />
      <x-text-input id="password" class="kt-input mt-2" type="password" name="password" required
        autocomplete="current-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
    </div>

    <div class="flex items-center justify-between mt-2">
      <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
        <input id="remember_me" type="checkbox"
          class="w-4 h-4 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
        <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
      </label>
    </div>

    <div class="pt-4">
      <button type="submit" class="kt-btn kt-btn-primary w-full">{{ __('Log in') }}</button>
    </div>

    @if (Route::has('password.request'))
      <div class="pt-3 text-center">
        <a href="{{ route('password.request') }}"
          class="text-blue-600 hover:text-blue-700 text-sm font-medium">{{ __('Lupa kata sandi?') }}</a>
      </div>
    @endif
  </form>

  @push('auth-footer')
    <div class="mt-4 text-center text-sm text-slate-600">
      Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">Daftar di
        sini</a>
    </div>
  @endpush
</x-guest-layout>
