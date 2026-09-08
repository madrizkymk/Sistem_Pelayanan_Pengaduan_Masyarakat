<x-guest-layout>
  <div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900 mb-1">Reset Kata Sandi</h2>
    <p class="text-slate-600 text-sm">Masukkan email terdaftar untuk menerima tautan reset kata sandi.</p>
  </div>

  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf

    <div>
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email" class="kt-input mt-2" type="email" name="email" :value="old('email')" required
        autofocus placeholder="nama@email.com" />
      <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
    </div>

    <div>
      <button type="submit" class="kt-btn kt-btn-primary w-full">Kirim Tautan Reset</button>
    </div>

    <div class="pt-3 text-center">
      <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">← Kembali ke
        Login</a>
    </div>
  </form>
</x-guest-layout>
