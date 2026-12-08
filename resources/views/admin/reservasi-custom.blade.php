@extends('admin.layout')
@section('title', 'Pesanan Custom')
@section('content')

<div class="bg-white rounded-xl border border-sand overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead class="bg-sand/60 text-left">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Dimensi</th>
                <th class="p-3 hidden md:table-cell">Kayu</th>
                <th class="p-3">Status</th>
                <th class="p-3 hidden lg:table-cell">Harga Est.</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $r)
            <tr class="border-t border-sand">
                <td class="p-3 text-muted">{{ $r->id }}</td>
                <td class="p-3">
                    <div class="font-medium">{{ $r->user->name }}</div>
                    <div class="text-xs text-muted">{{ $r->user->email }}</div>
                    <div class="text-xs text-muted">{{ $r->created_at->translatedFormat('d M Y') }}</div>
                </td>
                <td class="p-3 whitespace-nowrap">{{ $r->panjang }}×{{ $r->lebar }}×{{ $r->tinggi }} cm</td>
                <td class="p-3 hidden md:table-cell">
                    <div class="text-xs">{{ ucfirst($r->tipe_kayu) }}: {{ implode(', ', $r->jenis_kayu) }}</div>
                    <div class="text-xs text-muted capitalize">{{ $r->cat }}</div>
                </td>
                <td class="p-3">
                    @php $sc = match($r->status) {
                        'Menunggu' => 'bg-amber-100 text-amber-800',
                        'Diterima' => 'bg-green-100 text-green-800',
                        'Ditolak'  => 'bg-red-100 text-red-800',
                        'Selesai'  => 'bg-blue-100 text-blue-800',
                        default    => 'bg-sand text-muted',
                    }; @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $sc }}">{{ $r->status }}</span>
                </td>
                <td class="p-3 hidden lg:table-cell">
                    {{ $r->harga_estimasi ? 'Rp '.number_format($r->harga_estimasi,0,',','.') : '—' }}
                </td>
                <td class="p-3 text-right whitespace-nowrap">
                    <button onclick="openDetail({{ $r->id }})" class="text-wood hover:underline mr-2 text-xs">Detail</button>
                    <button onclick="openEdit({{ $r->id }})" class="text-ink hover:underline mr-2 text-xs">Kelola</button>
                    <button onclick="hapus({{ $r->id }})" class="text-red-700 hover:underline text-xs">Hapus</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-8 text-center text-muted">Belum ada pesanan custom.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($items->hasPages())
<div class="mt-4">{{ $items->links() }}</div>
@endif

{{-- Detail modal --}}
<div id="detailModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div id="detailBody" class="bg-white rounded-xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto text-sm"></div>
</div>

{{-- Kelola modal --}}
<div id="editModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md text-sm">
        <h2 class="font-serif text-lg font-semibold mb-4">Kelola Pesanan Custom</h2>
        <input type="hidden" id="edit_id">
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Status</label>
                <select id="edit_status" class="w-full px-3 py-2 rounded-lg border border-sand text-sm">
                    @foreach(['Menunggu','Diterima','Ditolak','Selesai'] as $s)
                    <option>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Harga Estimasi (Rp)</label>
                <input type="number" id="edit_harga" min="0" placeholder="0"
                       class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Estimasi Selesai</label>
                <input type="date" id="edit_estimasi"
                       class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Pesan ke Pelanggan</label>
                <textarea id="edit_catatan" rows="3" placeholder="Keterangan tambahan untuk pelanggan..."
                          class="w-full px-3 py-2 rounded-lg border border-sand resize-none"></textarea>
            </div>
        </div>
        <div class="flex justify-end gap-2 mt-5">
            <button onclick="closeModal('editModal')" class="px-4 py-2 rounded-lg border border-sand">Batal</button>
            <button onclick="saveEdit()" class="px-4 py-2 rounded-lg bg-wood text-white font-medium">Simpan</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Data dari server
const rows = @json($items->items());

function openDetail(id) {
    const r = rows.find(x => x.id === id);
    if (!r) return;
    detailBody.innerHTML = `
        <div class="flex justify-between items-start mb-4">
            <h2 class="font-serif text-xl font-semibold">Custom #${r.id}</h2>
            <button onclick="closeModal('detailModal')" class="text-muted hover:text-ink">✕</button>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm mb-4">
            <div><p class="text-xs text-muted">Pelanggan</p><p class="font-medium">${esc(r.user?.name)}</p><p class="text-xs text-muted">${esc(r.user?.email)}</p></div>
            <div><p class="text-xs text-muted">Status</p>${badge(r.status)}</div>
            <div><p class="text-xs text-muted">Dimensi</p><p class="font-medium">${r.panjang}×${r.lebar}×${r.tinggi} cm</p></div>
            <div><p class="text-xs text-muted">Finishing</p><p class="font-medium">${esc(r.cat)}</p></div>
            <div><p class="text-xs text-muted">Tipe Kayu</p><p class="font-medium capitalize">${esc(r.tipe_kayu)}</p></div>
            <div><p class="text-xs text-muted">Jenis Kayu</p><p class="font-medium">${(r.jenis_kayu||[]).join(', ')}</p></div>
            ${r.harga_estimasi ? `<div><p class="text-xs text-muted">Harga Est.</p><p class="font-semibold text-wood">${rupiah(r.harga_estimasi)}</p></div>` : ''}
            ${r.estimasi_selesai ? `<div><p class="text-xs text-muted">Est. Selesai</p><p class="font-medium">${r.estimasi_selesai}</p></div>` : ''}
        </div>
        ${r.catatan ? `<p class="text-xs text-muted mb-3">Catatan user: <span class="text-ink">${esc(r.catatan)}</span></p>` : ''}
        ${r.catatan_admin ? `<p class="text-xs text-muted mb-3">Pesan admin: <span class="text-ink">${esc(r.catatan_admin)}</span></p>` : ''}
        ${r.foto_referensi ? `<img src="/storage/${esc(r.foto_referensi)}" class="w-full max-h-56 object-cover rounded-xl mb-4">` : ''}
        <div class="flex gap-2 justify-end mt-2">
            <button onclick="closeModal('detailModal'); openEdit(${r.id})" class="px-4 py-2 rounded-lg bg-wood text-white text-sm font-medium">Kelola</button>
            <button onclick="closeModal('detailModal')" class="px-4 py-2 rounded-lg border border-sand text-sm">Tutup</button>
        </div>`;
    openModal('detailModal');
}

function openEdit(id) {
    const r = rows.find(x => x.id === id);
    if (!r) return;
    edit_id.value        = id;
    edit_status.value    = r.status;
    edit_harga.value     = r.harga_estimasi || '';
    edit_estimasi.value  = r.estimasi_selesai || '';
    edit_catatan.value   = r.catatan_admin || '';
    openModal('editModal');
}

async function saveEdit() {
    const id = edit_id.value;
    try {
        await api('PATCH', `/admin/reservasi-custom/${id}`, {
            status:           edit_status.value,
            harga_estimasi:   edit_harga.value || null,
            estimasi_selesai: edit_estimasi.value || null,
            catatan_admin:    edit_catatan.value || null,
        });
        closeModal('editModal');
        toast('Pesanan custom diperbarui');
        setTimeout(() => location.reload(), 800);
    } catch(e) { toast(e.message, false); }
}

async function hapus(id) {
    if (!confirm(`Hapus pesanan custom #${id}?`)) return;
    try {
        await api('DELETE', `/admin/reservasi-custom/${id}`);
        toast('Dihapus');
        setTimeout(() => location.reload(), 800);
    } catch(e) { toast(e.message, false); }
}
</script>
@endpush
