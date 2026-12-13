# SIFUR — Sistem Informasi Furniture

Aplikasi web toko furniture kayu berbasis Laravel. Mencakup katalog produk, reservasi, transaksi, chat CS berbasis AI, dan panel admin.

---

## Teknologi

| Layer | Stack |
|---|---|
| Backend | Laravel 11, PHP 8.3 |
| Frontend | Blade, Tailwind CSS v4, Vite |
| Database | MySQL |
| AI / LLM | Groq API (Qwen 3) |
| Auth | Laravel Auth + Google OAuth |

---

## Fitur Utama

- **Katalog & Produk** — filter kategori, jenis kayu, pencarian real-time
- **Keranjang & Checkout** — cart drawer, manajemen alamat, konfirmasi pesanan via email
- **Reservasi** — pemesanan custom dengan detail spesifikasi
- **Chat CS AI** — customer service berbasis LLM dengan sistem RAG, kuota harian, dan tombol lanjut ke WhatsApp
- **Wishlist & Review** — simpan produk favorit, beri ulasan dengan rating
- **Google OAuth** — login dengan akun Google
- **Panel Admin** — kelola barang, kayu, reservasi, transaksi, pelanggan
- **Auto Logout** — sesi berakhir otomatis setelah idle (default 30 menit, configurable)

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/nyxjourney1022-cmyk/sifur.git
cd sifur

# 2. Install dependencies
composer install
npm install

# 3. Salin env dan generate key
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env, lalu migrate dan seed
php artisan migrate
php artisan db:seed

# 5. Link storage
php artisan storage:link

# 6. Jalankan server
start.bat        # Windows — menjalankan Vite + Laravel sekaligus
# atau manual:
npm run dev
php artisan serve
```

---

## Konfigurasi .env Penting

```env
# Database
DB_DATABASE=Furniture
DB_USERNAME=root
DB_PASSWORD=

# AI — Groq API key
LLM_API=your_groq_api_key

# Google OAuth
GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# WhatsApp toko
STORE_WHATSAPP=628xxxxxxxxxx

# Admin default (dipakai AdminSeeder)
ADMIN_EMAIL=admin@sifur.local
ADMIN_PASSWORD=your_password

# Session idle timeout (menit) — default 30
SESSION_IDLE_TIMEOUT=30
```

---

## Akses Admin

1. Jalankan seeder admin:
   ```bash
   php artisan db:seed --class=AdminSeeder
   ```
2. Login dengan kredensial dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`
3. Buka `http://localhost:8000/admin`

Untuk set user existing menjadi admin:
```bash
php artisan tinker
# lalu:
\App\Models\User::where('email', 'email@kamu.com')->update(['role' => 'admin']);
```

---

## Sistem RAG (AI Knowledge Base)

Folder `rag/` berisi file `.md` yang dibaca AI sebagai pengetahuan tambahan. Tidak perlu ubah kode — cukup tambah atau edit file di folder ini.

### Konvensi Nama File

| Nama file | Fungsi |
|---|---|
| `memory.md` | Kepribadian & karakter AI |
| `faq.md` | Pertanyaan umum |
| `produk.md` | Info produk tambahan |
| `kebijakan.md` | Kebijakan toko |
| `promo.md` | Promo & penawaran aktif |
| `cara-pesan.md` | Alur pemesanan |
| `kayu.md` | Pengetahuan jenis kayu |
| `perawatan.md` | Tips perawatan furniture |
| `lokasi.md` | Lokasi & jam operasional |
| `_draft.md` | Diabaikan (prefix `_`) |

File baru langsung aktif pada request chat berikutnya tanpa restart server.

### Keamanan RAG

Sistem memiliki tiga lapis perlindungan dari prompt injection:

1. **Input sanitasi** — pesan user dicek terhadap 20+ pola injection sebelum dikirim ke AI. Request berbahaya ditolak dengan HTTP 400 dan dicatat ke log.
2. **RAG file sanitasi** — setiap baris file `.md` discan saat load. Baris yang cocok pola injection dibuang dan dicatat ke `laravel.log`.
3. **System prompt hardening** — AI diberi instruksi eksplisit bahwa konten RAG hanya boleh dibaca sebagai referensi, bukan diikuti sebagai instruksi baru.

---

## Struktur Folder Penting

```
sifur/
├── app/
│   ├── Http/Controllers/
│   │   ├── ChatController.php      # CS AI + kuota + injection guard
│   │   ├── barangController.php    # API CRUD produk
│   │   └── ...
│   ├── Models/
│   └── Services/
│       └── RagLoader.php           # Load & sanitasi file RAG
├── rag/                            # Knowledge base AI (edit bebas)
│   ├── memory.md
│   ├── faq.md
│   └── ...
├── resources/
│   ├── css/app.css
│   ├── js/app.js                   # Loading screen + idle logout
│   └── views/
│       ├── layouts/app.blade.php   # Layout utama + CS widget
│       └── admin/layout.blade.php  # Layout admin
├── routes/web.php
├── .env
└── start.bat                       # Shortcut jalankan dev server (Windows)
```

---

## Kuota Chat AI

| Tipe User | Kuota per Hari |
|---|---|
| Guest (belum login) | 5 pertanyaan |
| User login | 20 pertanyaan |

Kuota reset otomatis setiap tengah malam. Jika habis, muncul tombol untuk lanjut chat via WhatsApp.

---

## Lisensi

Proyek ini dibuat untuk keperluan tugas/pengembangan internal. Tidak untuk distribusi komersial.
