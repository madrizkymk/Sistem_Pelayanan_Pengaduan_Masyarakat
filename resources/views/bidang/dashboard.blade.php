<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Bidang</h2>
        <p class="mt-1 text-sm text-gray-500">Ringkasan pengaduan yang ditugaskan ke bidang Anda.</p>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid gap-4 sm:grid-cols-3 text-center">
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Total</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalPengaduan }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diproses</p>
        <p class="mt-4 text-3xl font-semibold text-amber-600">{{ $diproses }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Selesai</p>
        <p class="mt-4 text-3xl font-semibold text-emerald-600">{{ $selesai }}</p>
      </div>
    </div>

    <section class="kt-card">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Pengaduan Terbaru</h3>
          <p class="mt-1 text-sm text-slate-500">5 pengaduan terakhir yang ditugaskan ke bidang Anda.</p>
        </div>
      </div>

      <div class="kt-card-panel overflow-x-auto mt-6">
        <table class="kt-table min-w-full">
          <thead class="bg-slate-50">
            <tr>
              <th class="border px-4 py-3 text-left font-semibold text-slate-600">Nomor Pengaduan</th>
              <th class="border px-4 py-3 text-left font-semibold text-slate-600">Pelapor</th>
              <th class="border px-4 py-3 text-left font-semibold text-slate-600">Judul</th>
              <th class="border px-4 py-3 text-center font-semibold text-slate-600">Status</th>
              <th class="border px-4 py-3 text-center font-semibold text-slate-600">Tanggal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 bg-white">
            @forelse($latestPengaduans as $pengaduan)
              <tr>
                <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->no_pengaduan }}</td>
                <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->pelapor->nama }}</td>
                <td class="border px-4 py-4 text-slate-800">{{ $pengaduan->judul }}</td>
                <td class="border text-center px-4 py-4">
                  <span class="kt-badge status-{{ $pengaduan->status }}">
                    {{ ucfirst($pengaduan->status) }}
                  </span>
                </td>
                <td class="border text-center px-4 py-4 text-slate-500">{{ $pengaduan->created_at->format('d M Y') }}
                </td>
              </tr>
            @empty
              <tr>
                <td class="px-4 py-4 text-slate-500" colspan="5">Belum ada pengaduan yang ditugaskan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</x-app-layout>
