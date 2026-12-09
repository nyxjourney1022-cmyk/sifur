@extends('admin.layout')
@section('title', 'Pelanggan')
@section('content')

<input id="q" oninput="filterTable()" placeholder="Cari nama / telepon..."
       class="mb-4 px-3 py-2 rounded-lg border border-sand bg-white text-sm w-full sm:w-64">

<div class="bg-white rounded-xl border border-sand overflow-x-auto">
    <table class="w-full text-sm min-w-[480px]">
        <thead class="bg-sand/60 text-left">
            <tr>
                <th class="p-3">Nama</th>
                <th class="p-3 hidden sm:table-cell">Telepon</th>
                <th class="p-3 hidden md:table-cell">Alamat</th>
                <th class="p-3">Reservasi</th>
                <th class="p-3">Transaksi</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody id="rows">
            @forelse($pelanggan as $p)
            <tr class="border-t border-sand"
                data-search="{{ strtolower($p->nama . ' ' . $p->no_tlp) }}">
                <td class="p-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-sand flex items-center justify-center font-semibold shrink-0">
                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                        </span>
                        <div>
                            <p class="font-medium">{{ $p->nama }}</p>
                            <p class="sm:hidden text-xs text-muted">{{ $p->no_tlp }}</p>
                        </div>
                    </div>
                </td>
                <td class="p-3 hidden sm:table-cell whitespace-nowrap">{{ $p->no_tlp }}</td>
                <td class="p-3 hidden md:table-cell">{{ $p->alamat }}</td>
                <td class="p-3">{{ $p->reservasis_count }}</td>
                <td class="p-3">{{ $p->transaksis_count }}</td>
                <td class="p-3 text-right">
                    <button onclick="showDetail({{ $p->id }})" class="text-wood hover:underline text-sm">Detail</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-6 text-center text-muted">Belum ada pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">{{ $pelanggan->links() }}</div>

{{-- Modal detail --}}
<div id="modal-detail" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-5 w-full max-w-md max-h-[90vh] overflow-y-auto text-sm" id="modal-body"></div>
</div>

<script>
const pelangganData = @json($pelanggan->map(fn($p) => [
    'id'      => $p->id,
    'nama'    => $p->nama,
    'no_tlp'  => $p->no_tlp,
    'alamat'  => $p->alamat,
    'reservasis_count' => $p->reservasis_count,
    'transaksis_count' => $p->transaksis_count,
    'reservasis' => $p->reservasis->map(fn($r) => [
        'id'      => $r->id,
        'tanggal' => \Carbon\Carbon::parse($r->tanggal_reservasi)->translatedFormat('d M Y'),
        'status'  => $r->status,
    ]),
    'transaksis' => $p->transaksis->map(fn($t) => [
        'id'      => $t->id,
        'tanggal' => $t->tanggal_transaksi
            ? \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d M Y')
            : '-',
        'total'   => (float) ($t->total_harga ?? 0),
    ]),
]));

function filterTable() {
    const q = document.getElementById('q').value.toLowerCase();
    document.querySelectorAll('#rows tr[data-search]').forEach(tr => {
        tr.style.display = tr.dataset.search.includes(q) ? '' : 'none';
    });
}

function showDetail(id) {
    const p = pelangganData.find(x => x.id === id);
    if (!p) return;

    const reservasiRows = p.reservasis.length
        ? p.reservasis.map(r => `
            <div class="flex justify-between py-2 border-b border-sand gap-3">
                <span>Reservasi #${r.id}</span>
                <div class="text-right">
                    <p class="text-xs text-muted">${r.tanggal}</p>
                    <span class="text-xs font-medium">${r.status}</span>
                </div>
            </div>`).join('')
        : '<p class="text-muted text-xs py-2">Belum ada reservasi.</p>';

    const transaksiRows = p.transaksis.length
        ? p.transaksis.map(t => `
            <div class="flex justify-between py-2 border-b border-sand gap-3">
                <span>Transaksi #${t.id}</span>
                <div class="text-right">
                    <p class="text-xs text-muted">${t.tanggal}</p>
                    <p class="text-xs font-medium">Rp ${Number(t.total).toLocaleString('id-ID')}</p>
                </div>
            </div>`).join('')
        : '<p class="text-muted text-xs py-2">Belum ada transaksi.</p>';

    document.getElementById('modal-body').innerHTML = `
        <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-full bg-sand flex items-center justify-center font-semibold text-lg">${p.nama[0].toUpperCase()}</span>
            <div>
                <h2 class="font-serif text-xl font-semibold">${p.nama}</h2>
                <p class="text-muted text-xs">${p.no_tlp}</p>
            </div>
        </div>
        <p class="text-sm text-muted mb-4">${p.alamat}</p>
        <h3 class="font-semibold mb-2">Reservasi (${p.reservasis_count})</h3>
        <div class="border-t border-sand mb-4">${reservasiRows}</div>
        <h3 class="font-semibold mb-2">Transaksi (${p.transaksis_count})</h3>
        <div class="border-t border-sand">${transaksiRows}</div>
        <button onclick="document.getElementById('modal-detail').classList.add('hidden');document.getElementById('modal-detail').classList.remove('flex')"
                class="mt-5 w-full px-4 py-2 rounded-lg border border-sand">Tutup</button>`;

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
