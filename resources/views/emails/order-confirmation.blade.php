<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan #{{ $reservasi->id }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', Arial, sans-serif; background: #f5f0eb; color: #1a1a18; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 32px 16px; }
        .card { background: #ffffff; border-radius: 24px; overflow: hidden; }
        .header { background: #8B5E3C; padding: 32px; text-align: center; }
        .header h1 { font-size: 24px; font-weight: 600; color: #ffffff; letter-spacing: -0.5px; }
        .header p { color: rgba(255,255,255,0.75); font-size: 14px; margin-top: 6px; }
        .body { padding: 32px; }
        .greeting { font-size: 16px; color: #1a1a18; margin-bottom: 16px; }
        .status-badge { display: inline-block; background: #fef3c7; color: #92400e; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 999px; margin-bottom: 24px; }
        .section-title { font-size: 14px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 12px; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0ebe4; font-size: 14px; }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #6b7280; }
        .info-row .value { font-weight: 500; color: #1a1a18; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .items-table th { text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; padding: 8px 0; border-bottom: 2px solid #f0ebe4; }
        .items-table td { padding: 12px 0; border-bottom: 1px solid #f0ebe4; font-size: 14px; vertical-align: top; }
        .items-table tr:last-child td { border-bottom: none; }
        .item-name { font-weight: 500; color: #1a1a18; }
        .item-meta { font-size: 12px; color: #6b7280; margin-top: 2px; }
        .total-row { background: #f5f0eb; border-radius: 12px; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
        .total-label { font-weight: 600; color: #1a1a18; }
        .total-value { font-size: 20px; font-weight: 600; color: #8B5E3C; }
        .cta-btn { display: block; background: #8B5E3C; color: #ffffff !important; text-decoration: none; text-align: center; font-weight: 600; font-size: 15px; padding: 14px 24px; border-radius: 999px; margin: 24px 0; }
        .wa-btn { display: block; background: #22c55e; color: #ffffff !important; text-decoration: none; text-align: center; font-weight: 600; font-size: 14px; padding: 12px 24px; border-radius: 999px; margin-bottom: 16px; }
        .note { background: #fef9f0; border: 1px solid #fde68a; border-radius: 12px; padding: 14px 16px; font-size: 13px; color: #92400e; line-height: 1.6; margin-top: 24px; }
        .footer { text-align: center; padding: 24px 32px; border-top: 1px solid #f0ebe4; font-size: 12px; color: #9ca3af; }
        .footer strong { color: #1a1a18; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">

        {{-- Header --}}
        <div class="header">
            <h1>{{ $storeName }}</h1>
            <p>Konfirmasi Pesanan</p>
        </div>

        {{-- Body --}}
        <div class="body">
            <p class="greeting">Halo, <strong>{{ $reservasi->pelanggan->nama }}</strong>! 👋</p>
            <p style="font-size:14px; color:#4b5563; margin-bottom:16px; line-height:1.6;">
                Pesanan kamu sudah kami terima. Silakan lanjutkan pembayaran melalui WhatsApp kami agar pesanan segera diproses.
            </p>
            <span class="status-badge">{{ $reservasi->status }}</span>

            {{-- Info Pesanan --}}
            <p class="section-title">Informasi Pesanan</p>
            <div style="border: 1px solid #f0ebe4; border-radius: 12px; padding: 0 16px; margin-bottom: 24px;">
                <div class="info-row">
                    <span class="label">Nomor Pesanan</span>
                    <span class="value">#{{ $reservasi->id }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Tanggal</span>
                    <span class="value">{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->translatedFormat('d F Y, H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Nama Pelanggan</span>
                    <span class="value">{{ $reservasi->pelanggan->nama }}</span>
                </div>
            </div>

            {{-- Item Pesanan --}}
            <p class="section-title">Item Pesanan</p>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($reservasi->detailReservasis as $detail)
                    @php
                        $subtotal = $detail->barang->harga * $detail->jumlah;
                        $grandTotal += $subtotal;
                    @endphp
                    <tr>
                        <td>
                            <div class="item-name">{{ $detail->barang->nama_barang }}</div>
                            <div class="item-meta">Rp {{ number_format($detail->barang->harga, 0, ',', '.') }} / pcs</div>
                        </td>
                        <td style="text-align:center; color:#6b7280;">{{ $detail->jumlah }}</td>
                        <td style="text-align:right; font-weight:500;">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-row">
                <span class="total-label">Total Pembayaran</span>
                <span class="total-value">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

            {{-- CTA --}}
            <a href="{{ route('pesanan.show', $reservasi->id) }}" class="cta-btn">
                Lihat Detail Pesanan
            </a>
            <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo, saya ingin konfirmasi pembayaran pesanan #' . $reservasi->id) }}"
               class="wa-btn">
                💬 Konfirmasi Pembayaran via WhatsApp
            </a>

            <div class="note">
                <strong>Cara Pembayaran:</strong><br>
                Hubungi kami melalui WhatsApp dan sertakan nomor pesanan <strong>#{{ $reservasi->id }}</strong>.
                Admin kami akan memberikan informasi rekening dan mengkonfirmasi pesanan setelah pembayaran diterima.
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>Email ini dikirim otomatis oleh <strong>{{ $storeName }}</strong>.</p>
            <p style="margin-top:4px;">Jika kamu tidak merasa melakukan pesanan ini, abaikan email ini.</p>
        </div>

    </div>
</div>
</body>
</html>
