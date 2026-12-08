<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{margin:0;padding:0;background:#F4EFE6;font-family:'Inter',Arial,sans-serif;color:#2A2420}
.wrap{max-width:520px;margin:40px auto;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.07)}
.header{background:#1c1108;padding:32px 40px;text-align:center}
.header h1{margin:0;color:#c47c3a;font-size:20px;font-weight:700}
.header p{margin:6px 0 0;color:rgba(255,255,255,.65);font-size:13px}
.body{padding:32px 40px}
.table{width:100%;border-collapse:collapse;font-size:13px;margin-bottom:20px}
.table th{text-align:left;color:#8A5A3B;font-weight:600;padding:6px 0;border-bottom:1px solid #EBE3D4}
.table td{padding:8px 0;border-bottom:1px solid #F4EFE6}
.btn{display:inline-block;background:#8A5A3B;color:#fff;text-decoration:none;padding:12px 28px;border-radius:99px;font-size:14px;font-weight:600}
.footer{background:#F4EFE6;padding:18px 40px;text-align:center;font-size:12px;color:#4A413A;border-top:1px solid #EBE3D4}
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h1>{{ $storeName }} Admin</h1>
        <p>Pesanan Custom Baru Masuk</p>
    </div>
    <div class="body">
        <p style="font-size:14px;margin-bottom:20px">Pesanan custom baru dari <strong>{{ $reservasi->user->name }}</strong> ({{ $reservasi->user->email }}) membutuhkan konfirmasi harga dan estimasi pengerjaan.</p>

        <table class="table">
            <tr><th colspan="2">Detail Pesanan #{{ $reservasi->id }}</th></tr>
            <tr><td>Pelanggan</td><td>{{ $reservasi->user->name }}</td></tr>
            <tr><td>Email</td><td>{{ $reservasi->user->email }}</td></tr>
            <tr><td>Dimensi</td><td>{{ $reservasi->panjang }} × {{ $reservasi->lebar }} × {{ $reservasi->tinggi }} cm</td></tr>
            <tr><td>Finishing</td><td>{{ ucfirst($reservasi->cat) }}</td></tr>
            <tr><td>Tipe Kayu</td><td>{{ ucfirst($reservasi->tipe_kayu) }}</td></tr>
            <tr><td>Jenis Kayu</td><td>{{ implode(', ', $reservasi->jenis_kayu) }}</td></tr>
            @if($reservasi->catatan)
            <tr><td>Catatan</td><td>{{ $reservasi->catatan }}</td></tr>
            @endif
            @if($reservasi->foto_referensi)
            <tr><td>Foto Ref</td><td><a href="{{ asset('storage/'.$reservasi->foto_referensi) }}">Lihat foto</a></td></tr>
            @endif
        </table>

        <a href="{{ url('/admin/reservasi-custom') }}" class="btn">Buka Panel Admin</a>
    </div>
    <div class="footer">&copy; {{ date('Y') }} {{ $storeName }}</div>
</div>
</body>
</html>
