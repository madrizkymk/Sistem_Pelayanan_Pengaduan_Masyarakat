<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Ketua</h2>
        <p class="mt-1 text-sm text-gray-500">Monitoring seluruh pengaduan dalam sistem.</p>
      </div>
      <div class="flex items-center gap-2">
        <!-- page actions -->
      </div>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-6 text-center">
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Total</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $total }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Dikirim</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $dikirim }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diverifikasi</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $diverifikasi }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Diproses</p>
        <p class="mt-4 text-3xl font-semibold text-amber-600">{{ $diproses }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Selesai</p>
        <p class="mt-4 text-3xl font-semibold text-emerald-600">{{ $selesai }}</p>
      </div>
      <div class="kt-card-panel min-h-[170px]">
        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Ditolak</p>
        <p class="mt-4 text-3xl font-semibold text-rose-600">{{ $ditolak }}</p>
      </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Grafik Pengaduan per Status</h3>
        <div class="mt-6 chart-container">
          <canvas id="statusChart" class="w-full"></canvas>
        </div>
      </section>
      <section class="kt-card">
        <h3 class="text-lg font-semibold text-slate-900">Grafik Pengaduan per Kategori</h3>
        <div class="mt-6 chart-container">
          <canvas id="kategoriChart" class="w-full"></canvas>
        </div>
      </section>
    </div>

    <section class="kt-card">
      <h3 class="text-lg font-semibold text-slate-900">Pengaduan per Bidang</h3>
      <p class="mt-1 text-sm text-slate-500">Jumlah pengaduan yang ditugaskan ke tiap bidang.</p>
      <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($bidangStats as $b)
          <div class="kt-card-panel min-h-[170px]">
            <p class="text-sm text-slate-500">{{ $b->name }}</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $b->bidang_pengaduans_count }}</p>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const statusColors = {
        dikirim: '#64748b',
        diverifikasi: '#2563eb',
        diproses: '#f59e0b',
        selesai: '#10b981',
        ditolak: '#e11d48'
      };

      const statusCtx = document.getElementById('statusChart');
      const kategoriCtx = document.getElementById('kategoriChart');

      new Chart(statusCtx, {
        type: 'bar',
        data: {
          labels: {!! json_encode($statusLabels->toArray()) !!},
          datasets: [{
            label: 'Pengaduan',
            data: {!! json_encode($statusData->toArray()) !!},
            backgroundColor: [
              statusColors.dikirim,
              statusColors.diverifikasi,
              statusColors.diproses,
              statusColors.selesai,
              statusColors.ditolak
            ],
            borderRadius: 12,
            borderSkipped: false,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false,
            },
            tooltip: {
              mode: 'index',
              intersect: false,
            }
          },
          scales: {
            x: {
              grid: {
                display: false,
              },
              ticks: {
                color: '#475569',
                maxRotation: 45,
                minRotation: 45,
                font: {
                  size: 10,
                }
              }
            },
            y: {
              beginAtZero: true,
              ticks: {
                color: '#475569',
                precision: 0,
              }
            }
          }
        }
      });

      new Chart(kategoriCtx, {
        type: 'doughnut',
        data: {
          labels: {!! json_encode($kategoriLabels->toArray()) !!},
          datasets: [{
            label: 'Kategori',
            data: {!! json_encode($kategoriData->toArray()) !!},
            backgroundColor: ['#0ea5e9', '#7c3aed', '#22c55e', '#f97316', '#64748b'],
          }]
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
                  size: 10,
                }
              }
            }
          }
        }
      });
    });
  </script>
</x-app-layout>
