<x-guest-layout>
  <!-- Page Title -->
  <div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-2">Reset Password</h2>
    <p class="text-slate-600 text-sm">Buat password baru untuk akun Anda</p>
  </div>

  <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div>
      <x-input-label for="email" :value="__('Email Address')" />
      <x-text-input id="email" class="kt-input mt-2" type="email" name="email" :value="old('email', $request->email)" required
        autofocus autocomplete="username" placeholder="nama@email.com" />
      <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
    </div>

    <!-- Password -->
    <div>
      <x-input-label for="password" :value="__('New Password')" class="text-sm font-medium text-slate-700" />
      <x-text-input id="password" class="kt-input mt-2" type="password" name="password" required
        autocomplete="new-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
      <p class="mt-2 text-xs text-slate-500">Minimal 8 karakter, gunakan kombinasi huruf, angka, dan simbol</p>
    </div>

    <!-- Confirm Password -->
    <div>
      <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-medium text-slate-700" />
      <x-text-input id="password_confirmation" class="kt-input mt-2" type="password" name="password_confirmation"
        required autocomplete="new-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
    </div>

    <!-- Actions -->
    <div class="pt-4">
      <button type="submit" class="kt-btn kt-btn-primary w-full">{{ __('Simpan Password') }}</button>
    </div>
  </form>
</x-guest-layout>
