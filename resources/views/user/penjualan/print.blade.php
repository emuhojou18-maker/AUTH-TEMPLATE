<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .print-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .print-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .print-header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .print-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #f0f0f0;
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }
        table td {
            border: 1px solid #000;
            padding: 10px;
            font-size: 12px;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .print-footer {
            margin-top: 40px;
            text-align: right;
            font-size: 12px;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-container {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="btn-container no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="print-header">
        <h1>LAPORAN DATA PENJUALAN</h1>
        <p>{{ config('app.name') }}</p>
    </div>

    <div class="print-date">
        <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 10%;">Kode Barang</th>
                <th style="width: 15%;">Nama Barang</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 8%;">Jumlah</th>
                <th style="width: 15%;">Total Harga</th>
                <th style="width: 12%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $no = 1;
                $totalPendapatan = 0;
            @endphp
            @forelse($penjualans as $penjualan)
                @php
                    $totalPendapatan += $penjualan->total_harga;
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $penjualan->kode_barang }}</td>
                    <td>{{ $penjualan->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $penjualan->jumlah_jual }}</td>
                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $penjualan->created_at->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data penjualan</td>
                </tr>
            @endforelse
            @if($penjualans->count() > 0)
                <tr class="table-info">
                    <td colspan="5" style="text-align: right;"><strong>Total Pendapatan:</strong></td>
                    <td colspan="2"><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="print-footer">
        <p>Total Data: {{ count($penjualans) }} Penjualan</p>
    </div>
</body>
</html>
