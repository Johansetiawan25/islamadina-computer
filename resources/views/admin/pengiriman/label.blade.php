<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label Pengiriman - {{ $pesanan->kode_pesanan }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f1f5f9; color: #0f172a; padding: 20px; }
        .actions { max-width: 105mm; margin: 0 auto 12px; display: flex; gap: 8px; justify-content: flex-end; }
        .btn { padding: 8px 14px; font-size: 12px; font-weight: bold; border-radius: 8px; border: none; cursor: pointer; text-decoration: none; }
        .btn-print { background: #162B49; color: #fff; }
        .btn-back { background: #e2e8f0; color: #0f172a; }
        .label {
            width: 105mm;
            min-height: 148mm;
            margin: 0 auto;
            background: #fff;
            border: 2px solid #0f172a;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; }
        .brand { font-size: 16px; font-weight: 900; letter-spacing: 0.5px; }
        .courier { font-size: 13px; font-weight: 900; text-transform: uppercase; background: #0f172a; color: #fff; padding: 4px 8px; border-radius: 4px; }
        .resi-box { text-align: center; border: 1.5px dashed #0f172a; padding: 8px; }
        .resi-title { font-size: 10px; text-transform: uppercase; color: #475569; }
        .resi-code { font-size: 16px; font-weight: 900; letter-spacing: 1px; margin-top: 2px; font-family: monospace; }
        .section { border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; }
        .section-title { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #475569; margin-bottom: 3px; }
        .section p { font-size: 11px; line-height: 1.35; }
        .section strong { font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { text-align: left; padding: 3px 0; border-bottom: 1px dotted #cbd5e1; }
        th:last-child, td:last-child { text-align: right; }
        .footer { margin-top: auto; font-size: 9px; color: #475569; display: flex; justify-content: space-between; border-top: 1px solid #0f172a; padding-top: 6px; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .label { border: 2px solid #0f172a; width: 105mm; min-height: 148mm; page-break-after: always; }
            @page { size: A6 portrait; margin: 4mm; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('admin.pengiriman.index') }}" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Label</button>
    </div>

    <div class="label">
        <div class="header">
            <div>
                <div class="brand">ISCO</div>
                <div style="font-size: 9px; color: #475569;">Islamadina Computer</div>
            </div>
            <div class="courier">{{ $pesanan->kurir }} · {{ $pesanan->layanan_kurir }}</div>
        </div>

        <div class="resi-box">
            <div class="resi-title">Nomor Resi Pengiriman</div>
            <div class="resi-code">{{ $pesanan->no_resi ?? 'BELUM TERBIT' }}</div>
        </div>

        <div class="section">
            <div class="section-title">Penerima</div>
            <p><strong>{{ $pesanan->nama_penerima }}</strong></p>
            <p>{{ $pesanan->no_hp_penerima }}</p>
            <p>{{ $pesanan->alamat_pengiriman }} ({{ $pesanan->kode_pos }})</p>
        </div>

        <div class="section">
            <div class="section-title">Pengirim</div>
            <p><strong>{{ config('services.biteship.origin_contact_name') }}</strong></p>
            <p>{{ config('services.biteship.origin_contact_phone') }}</p>
            <p>{{ config('services.biteship.origin_address') }} ({{ config('services.biteship.origin_postal_code') }})</p>
        </div>

        <div class="section" style="border-bottom: none;">
            <div class="section-title">Isi Paket ({{ $pesanan->kode_pesanan }})</div>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanans as $detail)
                        <tr>
                            <td>{{ $detail->produk->nama_produk ?? 'Produk' }}</td>
                            <td>{{ $detail->jumlah }}x</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer">
            <span>Kode: {{ $pesanan->kode_pesanan }}</span>
            <span>{{ ($pesanan->tanggal_kirim ?? now())->format('d/m/Y') }}</span>
        </div>
    </div>
</body>
</html>