<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan ISCO ({{ $mulai }} s/d {{ $selesai }})</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #162B49;
            margin: 0;
            padding: 20px;
            font-size: 11px;
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 16px;
        }
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #162B49;
        }
        .btn-primary {
            background: #F59E0B;
            border-color: #F59E0B;
            color: #162B49;
        }
        .header {
            border-bottom: 2px solid #162B49;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0 0; color: #475569; font-size: 11px; }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 14px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }
        .summary-box {
            display: table-cell;
            width: 33.33%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            background: #f8fafc;
        }
        .summary-box .label { font-size: 10px; color: #64748b; }
        .summary-box .value { font-size: 14px; font-weight: bold; margin-top: 2px; }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th, table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data th {
            background: #162B49;
            color: #ffffff;
            font-size: 10px;
            text-align: left;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td {
            font-weight: bold;
            background: #f1f5f9;
        }
        .ttd {
            margin-top: 32px;
            width: 240px;
            margin-left: auto;
            text-align: center;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('admin.laporan.index', ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'status' => $status]) }}" class="btn">
            &larr; Kembali
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h1>ISCO &middot; ISLAMADINAH COMPUTER</h1>
        <p><strong>LAPORAN PENJUALAN</strong></p>
        <p>
            Periode: {{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }}
            &nbsp;|&nbsp; Status: {{ strtoupper(str_replace('_', ' ', $status)) }}
            &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ $totalTransaksi }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Unit Terjual</div>
            <div class="value">{{ $totalUnit }} unit</div>
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 120px;">Kode Pesanan</th>
                <th style="width: 95px;">Tanggal</th>
                <th style="width: 120px;">Pelanggan</th>
                <th>Rincian Produk</th>
                <th style="width: 95px;">Status</th>
                <th class="text-right" style="width: 95px;">Subtotal</th>
                <th class="text-right" style="width: 80px;">Ongkir</th>
                <th class="text-right" style="width: 95px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $index => $pesanan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pesanan->kode_pesanan }}</td>
                    <td>{{ $pesanan->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $pesanan->user?->name ?? $pesanan->nama_penerima }}</td>
                    <td>
                        {{ $pesanan->detailPesanans->map(fn ($d) => ($d->produk?->nama_produk ?? 'Produk tidak tersedia') . ' (' . $d->jumlah . 'x)')->implode(', ') }}
                    </td>
                    <td>{{ strtoupper(str_replace('_', ' ', $pesanan->status_pesanan ?? '-')) }}</td>
                    <td class="text-right">Rp{{ number_format($pesanan->detailPesanans->sum('subtotal'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp{{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
            @if($laporans->isNotEmpty())
                <tr class="total-row">
                    <td colspan="6" class="text-right">GRAND TOTAL</td>
                    <td class="text-right">Rp{{ number_format($totalSubtotalProduk, 0, ',', '.') }}</td>
                    <td class="text-right">Rp{{ number_format($totalOngkir, 0, ',', '.') }}</td>
                    <td class="text-right">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="ttd">
        <p>Yogyakarta, {{ now()->format('d/m/Y') }}</p>
        <p style="margin-bottom: 52px;">Administrator Toko</p>
        <p><strong>Admin Islamadinah Computer</strong></p>
    </div>
</body>
</html>