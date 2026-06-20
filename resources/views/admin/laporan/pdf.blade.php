<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Pengaduan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      color: #1f2937;
      margin: 0;
      padding: 0;
    }

    .container {
      padding: 24px;
    }

    .header {
      text-align: center;
      margin-bottom: 24px;
    }

    .header h1 {
      margin: 0;
      font-size: 24px;
    }

    .header p {
      margin: 4px 0 0;
      font-size: 12px;
    }

    .summary {
      margin-bottom: 20px;
    }

    .summary table {
      width: 100%;
      border-collapse: collapse;
    }

    .summary td {
      padding: 10px;
      border: 1px solid #d1d5db;
      font-size: 12px;
    }

    .summary td.title {
      background: #f8fafc;
      font-weight: 700;
      width: 33%;
    }

    .report-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 11px;
    }

    .report-table th,
    .report-table td {
      border: 1px solid #d1d5db;
      padding: 8px;
    }

    .report-table th {
      background: #f3f4f6;
      text-align: left;
    }

    .small {
      font-size: 11px;
      color: #6b7280;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <h1>Laporan Pengaduan</h1>
      <p class="small">Periode: {{ $periode }}</p>
      <p class="small">Dicetak: {{ $tanggalCetak }}</p>
    </div>

    <div class="summary">
      <table>
        <tr>
          <td class="title">Total Pengaduan</td>
          <td>{{ $total }}</td>
          <td class="title">Dikirim</td>
          <td>{{ $totalDikirim }}</td>
        </tr>
        <tr>
          <td class="title">Diverifikasi</td>
          <td>{{ $totalDiverifikasi }}</td>
          <td class="title">Diproses</td>
          <td>{{ $totalDiproses }}</td>
        </tr>
        <tr>
          <td class="title">Selesai</td>
          <td>{{ $totalSelesai }}</td>
          <td class="title">Ditolak</td>
          <td>{{ $totalDitolak }}</td>
        </tr>
      </table>
    </div>

    <table class="report-table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nomor Pengaduan</th>
          <th>Pelapor</th>
          <th>Kategori</th>
          <th>Judul</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($pengaduans as $index => $pengaduan)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $pengaduan->no_pengaduan }}</td>
            <td>{{ $pengaduan->pelapor->nama }}</td>
            <td>{{ $pengaduan->kategori }}</td>
            <td>{{ $pengaduan->judul }}</td>
            <td>{{ ucfirst($pengaduan->status) }}</td>
            <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>

</html>
