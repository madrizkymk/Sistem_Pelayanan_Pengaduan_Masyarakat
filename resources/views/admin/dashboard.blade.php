<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
        <p class="mt-1 text-sm text-gray-500">Ringkasan pengaduan, statistik, dan tren terbaru.</p>
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="text-center grid gap-4 sm:grid-cols-3 xl:grid-cols-6">
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Total</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalPengaduan }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Dikirim</p>
        <p class="mt-4 text-3xl font-semibold text-slate-700">{{ $totalDikirim }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diverifikasi</p>
        <p class="mt-4 text-3xl font-semibold text-sky-600">{{ $totalDiverifikasi }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diproses</p>
        <p class="mt-4 text-3xl font-semibold text-amber-600">{{ $totalDiproses }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Selesai</p>
        <p class="mt-4 text-3xl font-semibold text-emerald-600">{{ $totalSelesai }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Ditolak</p>
        <p class="mt-4 text-3xl font-semibold text-rose-600">{{ $totalDitolak }}</p>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
      <section class="kt-card">
        <div class="mb-4">
          <h3 class="text-base font-semibold text-slate-900">Pengaduan per Status</h3>
          <p class="mt-1 text-sm text-slate-500">Visualisasi distribusi status pengaduan.</p>
        </div>
        <div class="chart-container">
          <canvas id="statusChart" class="w-full"></canvas>
        </div>
      </section>

      <section class="kt-card">
        <div class="mb-4">
          <h3 class="text-base font-semibold text-slate-900">Pengaduan per Kategori</h3>
          <p class="mt-1 text-sm text-slate-500">Ringkasan kategori pengaduan.</p>
        </div>
        <div class="chart-container">
          <canvas id="categoryChart" class="w-full"></canvas>
        </div>
      </section>

      <section class="kt-card">
        <div class="mb-4">
          <h3 class="text-base font-semibold text-slate-900">Pengaduan per Bulan</h3>
          <p class="mt-1 text-sm text-slate-500">6 bulan terakhir.</p>
        </div>
        <div class="chart-container">
          <canvas id="monthlyChart" class="w-full"></canvas>
        </div>
      </section>
    </div>

    <section class="kt-card">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h2 class="text-xl font-semibold text-slate-900">Pengaduan Terbaru</h2>
          <p class="mt-1 text-sm text-slate-500">5 pengaduan terakhir masuk.</p>
        </div>
      </div>

      <div class="mt-6 overflow-x-auto">
        <table class="kt-table">
          <thead>
            <tr>
              <th class="text-left">No. Pengaduan</th>
              <th class="text-left">Nama</th>
              <th class="text-left">Kategori</th>
              <th class="text-center">Status</th>
              <th class="text-center">Tanggal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latestPengaduans as $pengaduan)
              <tr>
                <td>{{ $pengaduan->no_pengaduan }}</td>
                <td>{{ $pengaduan->pelapor->nama ?? '-' }}</td>
                <td>{{ $pengaduan->kategori }}</td>
                <td class="text-center">
                  <span class="kt-badge status-{{ $pengaduan->status }}">
                    {{ ucfirst($pengaduan->status) }}
                  </span>
                </td>
                <td class="border text-center px-4 py-4 text-slate-500">
                  {{ $pengaduan->created_at->format('d M Y') }}
                </td>
              </tr>
            @empty
              <tr>
                <td class="px-4 py-4 text-slate-500" colspan="5">Belum ada pengaduan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const statusColors = {
      dikirim: '#64748b',
      diverifikasi: '#2563eb',
      diproses: '#f59e0b',
      selesai: '#10b981',
      ditolak: '#e11d48'
    };

    const statusChart = new Chart(document.getElementById('statusChart'), {
      type: 'bar',
      data: {
        labels: @json($statusLabels),
        datasets: [{
          label: 'Jumlah Pengaduan',
          data: @json($statusData),
          backgroundColor: [
            statusColors.dikirim,
            statusColors.diverifikasi,
            statusColors.diproses,
            statusColors.selesai,
            statusColors.ditolak
          ],
          borderRadius: 12,
          borderSkipped: false,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            mode: 'index',
            intersect: false
          }
        },
        scales: {
          x: {
            grid: {
              display: false
            },
            ticks: {
              color: '#475569',
              maxRotation: 45,
              minRotation: 45,
              font: {
                size: 10
              }
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              color: '#475569'
            }
          }
        }
      }
    });

    new Chart(document.getElementById('categoryChart'), {
      type: 'doughnut',
      data: {
        labels: @json($categoryLabels),
        datasets: [{
          data: @json($categoryData),
          backgroundColor: ['#2563eb', '#0ea5e9', '#14b8a6', '#f59e0b', '#84cc16'],
          hoverOffset: 8,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: '#475569',
              usePointStyle: true,
              boxWidth: 8,
              font: {
                size: 10
              }
            }
          }
        }
      }
    });

    new Chart(document.getElementById('monthlyChart'), {
      type: 'line',
      data: {
        labels: @json($monthlyLabels),
        datasets: [{
          label: 'Pengaduan per Bulan',
          data: @json($monthlyData),
          borderColor: '#2563eb',
          backgroundColor: 'rgba(59,130,246,0.16)',
          fill: true,
          tension: 0.3,
          pointRadius: 4,
          pointBackgroundColor: '#2563eb',
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            mode: 'index',
            intersect: false
          }
        },
        scales: {
          x: {
            ticks: {
              color: '#475569'
            },
            grid: {
              display: false
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              color: '#475569'
            }
          }
        }
      }
    });
  </script>
</x-app-layout>
