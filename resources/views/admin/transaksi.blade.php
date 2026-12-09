@extends('admin.layout')
@section('title', 'Transaksi')
@section('content')

<div class="flex flex-col sm:flex-row gap-3 mb-4">
    <input id="q" oninput="filterTable()" placeholder="Cari nama pelanggan..."
           class="px-3 py-2 rounded-lg border border-sand bg-white text-sm sm:w-64">
</div>

<div class="bg-white rounded-xl border border-sand overflow-x-auto">
    <table class="w-full text-sm min-w-[520px]">
        <thead class="bg-sand/60 text-left">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3 hidden sm:table-cell">Tanggal</th>
                <th class="p-3">Total</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody id="rows">
            @forelse($transaksi as $t)
            <tr class="border-t border-sand" data-search="{{ strtolower($t->pelanggan->nama ?? '') }}">
                <td class="p-3 font-medium">{{ $t->id }}</td>
                <td class="p-3">{{ $t->pelanggan->nama ?? '-' }}</td>
                <td class="p-3 hidden sm:table-cell whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d M Y') }}
                </td>
                <td class="p-3 whitespace-nowrap">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td class="p-3 text-right">
                    <button onclick="showDetail({{ $t->id }})" class="text-wood hover:underline text-sm">Detail</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-6 text-center text-muted">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">{{ $transaksi->links() }}</div>

{{-- Modal detail --}}
<div id="modal-detail" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-5 w-full max-w-md max-h-[90vh] overflow-y-auto text-sm" id="modal-body">
    </div>
</div>

{{-- Data JSON untuk modal --}}
<script>
const transaksiData = @json($transaksi->map(fn($t) => [
    'id'        => $t->id,
    'pelanggan' => $t->pelanggan->nama ?? '-',
    'no_tlp'    => $t->pelanggan->no_tlp ?? '-',
    'tanggal'   => \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d M Y'),
    'total'     => (float) ($t->total_harga ?? 0),
    'items'     => $t->detailTransaksis->map(fn($d) => [
        'nama'    => $d->barang->nama_barang ?? '-',
        'qty'     => $d->jumlah ?? 0,
        'harga'   => (float) ($d->harga_satuan ?? 0),
        'subtotal'=> (float) ($d->subtotal ?? ($d->jumlah * ($d->harga_satuan ?? 0))),
    ])->values(),
])->values());

function filterTable() {
    const q = document.getElementById('q').value.toLowerCase();
    document.querySelectorAll('#rows tr[data-search]').forEach(tr => {
        tr.style.display = tr.dataset.search.includes(q) ? '' : 'none';
    });
}

function showDetail(id) {
    const t = transaksiData.find(x => x.id === id);
    if (!t) return;

    const items = t.items.map(i => `
        <div class="flex justify-between py-2 border-b border-sand gap-3">
            <span>${i.nama} <span class="text-muted">×${i.qty}</span></span>
            <span class="whitespace-nowrap">Rp ${Number(i.subtotal).toLocaleString('id-ID')}</span>
        </div>`).join('');

    document.getElementById('modal-body').innerHTML = `
        <div class="flex justify-between items-start mb-3">
            <h2 class="font-serif text-xl font-semibold">Transaksi #${t.id}</h2>
        </div>
        <p class="font-medium">${t.pelanggan}</p>
        <p class="text-xs text-muted mb-1">${t.no_tlp}</p>
        <p class="text-xs text-muted mb-3">${t.tanggal}</p>
        <div class="border-t border-sand">${items}</div>
        <div class="flex justify-between font-semibold mt-3 mb-4">
            <span>Total</span>
            <span>Rp ${Number(t.total).toLocaleString('id-ID')}</span>
        </div>
        <button onclick="document.getElementById('modal-detail').classList.replace('flex','hidden').then?.() || document.getElementById('modal-detail').classList.add('hidden').toString()"
                class="w-full px-4 py-2 rounded-lg border border-sand">Tutup</button>`;

    document.getElementById('modal-detail').classList.remove('hidden');
    document.getElementById('modal-detail').classList.add('flex');
}

document.getElementById('modal-detail').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.remove('flex');
        this.classList.add('hidden');
    }
});
</script>
@endsection
