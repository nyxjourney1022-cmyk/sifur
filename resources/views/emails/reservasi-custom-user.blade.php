<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{margin:0;padding:0;background:#F4EFE6;font-family:'Inter',Arial,sans-serif;color:#2A2420}
.wrap{max-width:520px;margin:40px auto;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.07)}
.header{background:#8A5A3B;padding:32px 40px;text-align:center}
.header h1{margin:0;color:#fff;font-size:20px;font-weight:700}
.header p{margin:6px 0 0;color:rgba(255,255,255,.75);font-size:13px}
.body{padding:32px 40px}
.greeting{font-size:15px;margin-bottom:14px}
.desc{font-size:14px;color:#4A413A;line-height:1.6;margin-bottom:24px}
.table{width:100%;border-collapse:collapse;font-size:13px;margin-bottom:20px}
.table th{text-align:left;color:#8A5A3B;font-weight:600;padding:6px 0;border-bottom:1px solid #EBE3D4}
.table td{padding:8px 0;border-bottom:1px solid #F4EFE6;color:#2A2420}
.box{background:#F4EFE6;border-radius:12px;padding:16px 20px;font-size:13px;margin-bottom:20px}
.wa-btn{display:inline-block;background:#25D366;color:#fff;text-decoration:none;padding:12px 28px;border-radius:99px;font-size:14px;font-weight:600;margin-top:4px}
.footer{background:#F4EFE6;padding:18px 40px;text-align:center;font-size:12px;color:#4A413A;border-top:1px solid #EBE3D4}
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h1>{{ $storeName }}</h1>
        <p>Konfirmasi Pesanan Custom #{{ $reservasi->id }}</p>
    </div>
    <div class="body">
        <p class="greeting">Halo, <strong>{{ $reservasi->user->name }}</strong> 👋</p>
        <p class="desc">
            Pesanan furniture custom kamu sudah kami terima. Tim kami akan menghubungi kamu secepatnya lewat email atau WhatsApp untuk konfirmasi <strong>harga dan detail pengerjaan</strong>.
        </p>

        <table class="table">
            <tr><th colspan="2">Spesifikasi Pesanan</th></tr>
            <tr><td>Dimensi</td><td>{{ $reservasi->panjang }} × {{ $reservasi->lebar }} × {{ $reservasi->tinggi }} cm (P × L × T)</td></tr>
            <tr><td>Finishing / Cat</td><td>{{ ucfirst($reservasi->cat) }}</td></tr>
            <tr><td>Tipe Kayu</td><td>{{ ucfirst($reservasi->tipe_kayu) }}</td></tr>
            <tr><td>Jenis Kayu</td><td>{{ implode(', ', $reservasi->jenis_kayu) }}</td></tr>
            @if($reservasi->catatan)
            <tr><td>Catatan</td><td>{{ $reservasi->catatan }}</td></tr>
            @endif
        </table>

        <div class="box">
            ⚠️ <strong>Harga belum ditentukan.</strong> Estimasi biaya dan waktu pengerjaan akan kami sampaikan lewat email setelah tim kami meninjau spesifikasi kamu.
        </div>

        <p style="font-size:13px;color:#4A413A;margin-bottom:12px">Atau kamu bisa langsung hubungi kami via WhatsApp:</p>
        <a href="https://wa.me/{{ preg_replace('/\D/','',$storeWhatsapp) }}?text={{ urlencode('Halo, saya ingin menindaklanjuti pesanan custom #'.$reservasi->id.' atas nama '.$reservasi->user->name) }}"
           class="wa-btn">Chat WhatsApp</a>
    </div>
    <div class="footer">&copy; {{ date('Y') }} {{ $storeName }} &nbsp;·&nbsp; Jangan balas email ini</div>
</div>
</body>
</html>
