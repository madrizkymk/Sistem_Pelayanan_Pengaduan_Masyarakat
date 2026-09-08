<x-guest-layout>
  <!-- Page Title -->
  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900 mb-1">Daftar</h2>
    <p class="text-slate-600 text-sm">Buat akun untuk mengirim dan memantau pengaduan</p>
  </div>

  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
      <x-input-label for="name" :value="__('Full Name')" />
      <x-text-input id="name" class="kt-input mt-2" type="text" name="name" :value="old('name')" required autofocus
        autocomplete="name" placeholder="Nama Lengkap Anda" />
      <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm" />
    </div>

    <div>
      <x-input-label for="email" :value="__('Email Address')" />
      <x-text-input id="email" class="kt-input mt-2" type="email" name="email" :value="old('email')" required
        autocomplete="username" placeholder="nama@email.com" />
      <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
    </div>

    <div>
      <x-input-label for="password" :value="__('Password')" />
      <x-text-input id="password" class="kt-input mt-2" type="password" name="password" required
        autocomplete="new-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
      <p class="mt-2 text-xs text-slate-500">Minimal 8 karakter, gunakan kombinasi huruf, angka, dan simbol</p>
    </div>

    <div>
      <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
      <x-text-input id="password_confirmation" class="kt-input mt-2" type="password" name="password_confirmation"
        required autocomplete="new-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
    </div>

    <div class="pt-4">
      <button type="submit" class="kt-btn kt-btn-primary w-full">{{ __('Register') }}</button>
    </div>
  </form>

  @push('auth-footer')
    <div class="mt-4 text-center text-sm text-slate-600">
      Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Masuk di
        sini</a>
    </div>
  @endpush
</x-guest-layout>
