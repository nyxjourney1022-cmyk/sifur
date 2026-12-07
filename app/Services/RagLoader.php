<?php

namespace App\Services;

/**
 * RagLoader — membaca semua file .md di folder /rag
 * dan mengklasifikasikan isinya berdasarkan nama file.
 *
 * Konvensi nama file:
 *   memory.*       → kepribadian, karakter, gaya bicara AI
 *   faq.*          → pertanyaan & jawaban umum
 *   produk.*       → informasi produk tambahan / custom
 *   kebijakan.*    → kebijakan toko (pengiriman, retur, garansi)
 *   promo.*        → promo, diskon, penawaran aktif
 *   cara-pesan.*   → alur pemesanan
 *   kayu.*         → pengetahuan jenis kayu
 *   perawatan.*    → tips perawatan furniture
 *   [lainnya]      → dimasukkan sebagai "Informasi Tambahan"
 *
 * File yang diawali _ atau . diabaikan (draft/hidden).
 */
class RagLoader
{
    protected string $ragDir;

    // Map prefix nama file → label section di system prompt
    protected array $categoryMap = [
        'memory'      => 'Kepribadian & Karakter AI',
        'faq'         => 'FAQ (Pertanyaan Umum)',
        'produk'      => 'Informasi Produk Tambahan',
        'kebijakan'   => 'Kebijakan Toko',
        'promo'       => 'Promo & Penawaran Aktif',
        'cara-pesan'  => 'Cara Pemesanan',
        'cara_pesan'  => 'Cara Pemesanan',
        'kayu'        => 'Pengetahuan Jenis Kayu',
        'perawatan'   => 'Tips Perawatan Furniture',
        'lokasi'      => 'Lokasi & Jam Operasional',
        'testimoni'   => 'Testimoni & Ulasan Pelanggan',
    ];

    public function __construct(?string $ragDir = null)
    {
        $this->ragDir = $ragDir ?? base_path('rag');
    }

    /**
     * Load semua file RAG dan return sebagai string siap inject ke system prompt.
     * Return string kosong jika folder tidak ada atau tidak ada file.
     */
    public function load(): string
    {
        if (!is_dir($this->ragDir)) {
            return '';
        }

        $files = glob($this->ragDir . '/*.md');
        if (empty($files)) {
            return '';
        }

        // Kelompokkan per kategori
        $sections = [];

        foreach ($files as $file) {
            $filename = basename($file);

            // Abaikan file draft (diawali _ atau .)
            if (str_starts_with($filename, '_') || str_starts_with($filename, '.')) {
                continue;
            }

            $content = trim(file_get_contents($file));
            if (empty($content)) {
                continue;
            }

            $category = $this->classify($filename);

            if (!isset($sections[$category])) {
                $sections[$category] = [];
            }
            $sections[$category][] = $content;
        }

        if (empty($sections)) {
            return '';
        }

        // Susun jadi blok teks untuk system prompt
        $blocks = [];
        foreach ($sections as $category => $contents) {
            $blocks[] = "### {$category}\n" . implode("\n\n---\n\n", $contents);
        }

        return "\n\n## Pengetahuan Tambahan\n\n" . implode("\n\n", $blocks);
    }

    /**
     * Klasifikasi nama file ke label kategori.
     * Ambil prefix sebelum titik pertama (e.g. "memory.md" → "memory").
     */
    public function classify(string $filename): string
    {
        // Ambil nama tanpa ekstensi, lowercase
        $name = strtolower(pathinfo($filename, PATHINFO_FILENAME));

        // Cek exact match dulu
        if (isset($this->categoryMap[$name])) {
            return $this->categoryMap[$name];
        }

        // Cek prefix (e.g. "faq-pengiriman" → "faq")
        foreach ($this->categoryMap as $prefix => $label) {
            if (str_starts_with($name, $prefix)) {
                return $label;
            }
        }

        // Fallback: pakai nama file sebagai label, title case
        return 'Informasi Tambahan: ' . ucwords(str_replace(['-', '_'], ' ', $name));
    }

    /**
     * List semua file RAG yang aktif beserta kategorinya.
     * Berguna untuk debugging / admin panel.
     */
    public function list(): array
    {
        if (!is_dir($this->ragDir)) {
            return [];
        }

        $files = glob($this->ragDir . '/*.md');
        $result = [];

        foreach ($files as $file) {
            $filename = basename($file);
            if (str_starts_with($filename, '_') || str_starts_with($filename, '.')) {
                continue;
            }

            $result[] = [
                'file'     => $filename,
                'category' => $this->classify($filename),
                'size'     => filesize($file),
                'modified' => date('Y-m-d H:i', filemtime($file)),
            ];
        }

        return $result;
    }
}
