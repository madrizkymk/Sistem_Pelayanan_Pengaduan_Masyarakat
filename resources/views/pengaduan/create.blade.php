@extends('layouts.public')

@section('content')
  <div class="mx-auto max-w-3xl space-y-6">
    <div class="kt-card p-8">
      <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Kirim Pengaduan</h1>
        <p class="mt-2 text-sm text-slate-500">Laporkan keluhan atau aspirasi Anda ke Karang Taruna Kampung Makasar.</p>
      </div>

      @if ($errors->any())
        <div class="mb-6">
          <x-alert type="error">
            <ul class="space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </x-alert>
        </div>
      @endif

      <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
          <label for="nama" class="block text-sm font-medium text-slate-700">Nama</label>
          <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="kt-input mt-2" required>
        </div>

        <div>
          <label for="no_hp" class="block text-sm font-medium text-slate-700">No HP</label>
          <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" class="kt-input mt-2" required>
        </div>

        <div>
          <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat</label>
          <textarea name="alamat" id="alamat" rows="3" class="kt-input mt-2" required>{{ old('alamat') }}</textarea>
        </div>

        <div>
          <label for="kategori" class="block text-sm font-medium text-slate-700">Kategori</label>
          <select name="kategori" id="kategori" class="kt-input mt-2" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoris as $kategori)
              <option value="{{ $kategori }}" {{ old('kategori') === $kategori ? 'selected' : '' }}>
                {{ $kategori }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="judul" class="block text-sm font-medium text-slate-700">Judul Pengaduan</label>
          <input type="text" name="judul" id="judul" value="{{ old('judul') }}" class="kt-input mt-2" required>
        </div>

        <div>
          <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" rows="5" class="kt-input mt-2" required>{{ old('deskripsi') }}</textarea>
        </div>

        <div>
          <label for="foto" class="block text-sm font-medium text-slate-700">Foto Pengaduan</label>
          <input type="file" name="foto" id="foto" accept="image/*"
            class="kt-input mt-2 file:mr-4 file:rounded-full file:border-0 file:bg-[var(--kt-primary)] file:px-4 file:py-2 file:text-sm file:text-white" />
        </div>
        <div>
          <x-primary-button class="w-full">Kirim Pengaduan</x-primary-button>
        </div>
      </form>
    </div>
  </div>
@endsection
