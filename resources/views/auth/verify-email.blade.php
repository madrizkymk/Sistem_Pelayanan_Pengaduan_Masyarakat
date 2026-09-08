<x-guest-layout>
  <!-- Page Title -->
  <div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-2">Verifikasi Email</h2>
    <p class="text-slate-600 text-sm">Selesaikan langkah verifikasi untuk mengaktifkan akun Anda</p>
  </div>

  <!-- Info Alert -->
  <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
    <p class="text-sm text-blue-800">
      Kami telah mengirimkan link verifikasi ke email Anda. Silakan cek email Anda (termasuk folder spam) dan klik link
      untuk memverifikasi akun.
    </p>
  </div>

  <!-- Success Message -->
  @if (session('status') == 'verification-link-sent')
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
      <p class="text-sm text-green-800 font-medium">
        ✓ Link verifikasi baru telah dikirim ke email Anda.
      </p>
    </div>
  @endif

  <!-- Actions -->
  <div class="space-y-4 pt-4">
    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="kt-btn kt-btn-primary w-full">
        {{ __('Resend Verification Email') }}
      </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="kt-btn kt-btn-secondary w-full">
        {{ __('Log Out') }}
      </button>
    </form>
  </div>

  <!-- Additional Help -->
  <div class="mt-8 pt-6 border-t border-slate-200">
    <p class="text-sm text-slate-600 text-center">
      Belum menerima email?
      <span class="block mt-2">Periksa folder spam atau tunggu beberapa menit dan coba minta ulang.</span>
    </p>
  </div>
</x-guest-layout>
