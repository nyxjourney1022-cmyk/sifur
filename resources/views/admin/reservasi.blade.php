@extends('admin.layout')
@section('title', 'Reservasi')
@section('content')

{{-- Tab switcher --}}
<div class="flex gap-1 bg-sand rounded-xl p-1 mb-5 w-fit">
    <button id="tab-pending" onclick="switchTab('pending')"
            class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-colors bg-white text-ink shadow-sm flex items-center gap-2">
        Perlu Konfirmasi
        <span id="badge-pending" class="hidden min-w-[20px] h-5 px-1.5 bg-amber-400 text-ink text-[11px] font-bold rounded-full flex items-center justify-center"></span>
    </button>
    <button id="tab-riwayat" onclick="switchTab('riwayat')"
            class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-colors text-muted">
        Semua Riwayat
    </button>
</div>

{{-- ══ PANEL PENDING ═══════════════════════════════════════════ --}}
<div id="panel-pending">
    <div class="bg-white rounded-xl border border-sand overflow-x-auto">
        <table class="w-full text-sm min-w-[500px]">
            <thead class="bg-sand/60 text-left">
                <tr>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3 hidden sm:table-cell">Tanggal</th>
                    <th class="p-3 hidden md:table-cell">Barang</th>
                    <th class="p-3">Bayar</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="rows-pending">
                <tr><td colspan="5" class="p-6 text-center text-muted">Memuat...</td></tr>
            </tbody>
        </table>
    </div>
    <p id="empty-pending" class="hidden text-center text-muted text-sm py-10">Tidak ada reservasi yang perlu dikonfirmasi.</p>
</div>

{{-- ══ PANEL RIWAYAT ═══════════════════════════════════════════ --}}
<div id="panel-riwayat" class="hidden">
    <div class="flex flex-col sm:flex-row gap-3 mb-4">
        <select id="fStatus" onchange="renderRiwayat()" class="px-3 py-2 rounded-lg border border-sand bg-white text-sm">
            <option value="">Semua status</option>
            @foreach(['Menunggu','Diproses','Selesai','Dibatalkan'] as $s)<option>{{ $s }}</option>@endforeach
        </select>
        <button onclick="openForm()" class="sm:ml-auto px-4 py-2 rounded-lg bg-wood hover:bg-wood-dark text-white text-sm font-medium">+ Tambah Reservasi</button>
    </div>
    <div class="bg-white rounded-xl border border-sand overflow-x-auto">
        <table class="w-full text-sm min-w-[560px]">
            <thead class="bg-sand/60 text-left">
                <tr>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3 hidden sm:table-cell">Tanggal</th>
                    <th class="p-3 hidden md:table-cell">Barang</th>
                    <th class="p-3">Status</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody id="rows-riwayat">
                <tr><td colspan="5" class="p-6 text-center text-muted">Memuat...</td></tr>
            </tbody>
        </table>
    </div>
    <div class="flex justify-center items-center gap-2 mt-4 text-sm">
        <button id="prev" onclick="loadRiwayat(page-1)" class="px-3 py-1 rounded border border-sand bg-white disabled:opacity-40">‹</button>
        <span id="pageInfo"></span>
        <button id="next" onclick="loadRiwayat(page+1)" class="px-3 py-1 rounded border border-sand bg-white disabled:opacity-40">›</button>
    </div>
</div>

{{-- Modal estimasi hari saat terima --}}
<div id="terimaModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-sm text-sm">
        <h3 class="font-serif text-lg font-semibold mb-3">Terima Reservasi</h3>

        {{-- Peringatan belum bayar --}}
        <div id="terima-warn-bayar" class="hidden mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start gap-2">
            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-red-700">Pelanggan belum melakukan pembayaran!</p>
                <p class="text-xs text-red-600 mt-0.5">Metode Transfer — konfirmasi pembayaran belum diterima. Pastikan transfer sudah masuk sebelum menerima reservasi ini.</p>
            </div>
        </div>

        <label class="block text-sm font-medium text-ink mb-1.5">Estimasi pengerjaan (hari)</label>
        <input type="number" id="estimasi_hari_input" value="7" min="1" max="365"
               class="w-full px-3 py-2 rounded-lg border border-sand mb-4">
        <p class="text-xs text-muted mb-4">Kalender ambil pelanggan akan dikunci sampai tanggal estimasi selesai.</p>
        <div class="flex gap-2 justify-end">
            <button onclick="closeModal('terimaModal')" class="px-4 py-2 rounded-lg border border-sand">Batal</button>
            <button id="terimaConfirmBtn" onclick="doTerima()"
                    class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium">Terima Tetap</button>
        </div>
    </div>
</div>

{{-- Detail modal --}}
<div id="detailModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-5 sm:p-6 w-full max-w-md max-h-[90vh] overflow-y-auto text-sm" id="detailBody"></div>
</div>

{{-- Form tambah/edit --}}
<div id="modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-5 sm:p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto text-sm">
        <h2 id="mTitle" class="font-serif text-xl font-semibold mb-4"></h2>
        <div id="pelangganBox" class="space-y-3 mb-3">
            <input id="f_nama"   placeholder="Nama pelanggan" class="w-full px-3 py-2 rounded-lg border border-sand">
            <input id="f_tlp"    placeholder="No. telepon"    class="w-full px-3 py-2 rounded-lg border border-sand">
            <textarea id="f_alamat" placeholder="Alamat" rows="2" class="w-full px-3 py-2 rounded-lg border border-sand"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-3 mb-3">
            <input id="f_tgl" type="date" class="px-3 py-2 rounded-lg border border-sand">
            <select id="f_status" class="px-3 py-2 rounded-lg border border-sand">
                @foreach(['Menunggu','Diproses','Selesai','Dibatalkan'] as $s)<option>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div id="details" class="space-y-2"></div>
        <button onclick="addDetail()" class="mt-2 text-wood hover:underline text-sm">+ Tambah barang</button>
        <div class="flex justify-end gap-2 mt-5">
            <button onclick="closeModal('modal')" class="px-4 py-2 rounded-lg border border-sand">Batal</button>
            <button onclick="save()" class="px-4 py-2 rounded-lg bg-wood text-white font-medium">Simpan</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let barang = [], allItems = [], page = 1, editId = null;

// ── Tab ───────────────────────────────────────────────────────
function switchTab(tab) {
    ['pending','riwayat'].forEach(t => {
        document.getElementById('panel-' + t).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById('tab-' + t);
        if (t === tab) {
            btn.classList.add('bg-white','text-ink','shadow-sm');
            btn.classList.remove('text-muted');
        } else {
            btn.classList.remove('bg-white','text-ink','shadow-sm');
            btn.classList.add('text-muted');
        }
    });
}

// ── Load semua data ───────────────────────────────────────────
async function loadAll() {
    try {
        if (!barang.length) barang = (await api('GET', '/api/barang')).data;
        // Ambil semua page — untuk pending kita perlu semua data 'Menunggu'
        const r = await api('GET', `/api/reservasi?page=1&per_page=200`);
        allItems = r.data.data ?? r.data;
        renderPending();
    } catch(e) { toast(e.message, false); }
}

async function loadRiwayat(p = 1) {
    try {
        if (!barang.length) barang = (await api('GET', '/api/barang')).data;
        const r = (await api('GET', `/api/reservasi?page=${p}`)).data;
        page = r.current_page;
        allItems = r.data;
        pageInfo.textContent = `Halaman ${r.current_page} / ${r.last_page}`;
        prev.disabled = r.current_page <= 1;
        next.disabled = r.current_page >= r.last_page;
        renderRiwayat();
    } catch(e) { toast(e.message, false); }
}

// ── Render pending ────────────────────────────────────────────
function renderPending() {
    const pending = allItems.filter(x => x.status === 'Menunggu');

    // Update badge di sidebar dan tab
    const badgeEl = document.getElementById('badge-pending');
    if (pending.length > 0) {
        badgeEl.textContent = pending.length > 99 ? '99+' : pending.length;
        badgeEl.classList.remove('hidden');
    } else {
        badgeEl.classList.add('hidden');
    }

    const tbody = document.getElementById('rows-pending');
    const empty = document.getElementById('empty-pending');

    if (!pending.length) {
        tbody.closest('.bg-white').classList.add('hidden');
        empty.classList.remove('hidden');
        return;
    }

    tbody.closest('.bg-white').classList.remove('hidden');
    empty.classList.add('hidden');

    tbody.innerHTML = pending.map(x => `
        <tr class="border-t border-sand" id="row-p-${x.id}">
            <td class="p-3">
                <div class="font-medium">${esc(x.pelanggan?.nama)}</div>
                <div class="text-xs text-muted">${esc(x.pelanggan?.no_tlp)}</div>
            </td>
            <td class="p-3 hidden sm:table-cell whitespace-nowrap">${esc(x.tanggal_reservasi).slice(0,10)}</td>
            <td class="p-3 hidden md:table-cell text-xs text-muted">
                ${(x.detail_reservasis ?? []).map(d => `${esc(d.barang?.nama_barang)} ×${d.jumlah}`).join('<br>')}
            </td>
            <td class="p-3">
                ${x.metode_pengiriman === 'non-cod'
                    ? (x.sudah_dibayar
                        ? `<span class="inline-flex items-center gap-1 text-xs text-green-700 font-medium">
                               <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Lunas
                               ${x.bukti_bayar ? `<a href="/storage/${x.bukti_bayar}" target="_blank" class="underline text-muted ml-1">bukti</a>` : ''}
                           </span>`
                        : `<span class="inline-flex items-center gap-1 text-xs text-red-600 font-medium">
                               <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span> Belum Bayar
                           </span>`)
                    : `<span class="text-xs text-muted">COD</span>`}
            </td>
            <td class="p-3 text-right whitespace-nowrap">
                <button onclick="showDetail(${x.id}, allItems)" class="text-ink hover:underline mr-2 text-xs">Detail</button>
                <button onclick="konfirmasi(${x.id}, 'Diproses')"
                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg mr-1">
                    Terima
                </button>
                <button onclick="konfirmasi(${x.id}, 'Ditolak')"
                        class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                    Tolak
                </button>
            </td>
        </tr>`).join('');
}

// ── Render riwayat ────────────────────────────────────────────
function renderRiwayat() {
    const list = allItems.filter(x => !fStatus.value || x.status === fStatus.value);
    rows_riwayat.innerHTML = list.length ? list.map(x => `
        <tr class="border-t border-sand">
            <td class="p-3">
                <div class="font-medium">${esc(x.pelanggan?.nama)}</div>
                <div class="text-xs text-muted">${esc(x.pelanggan?.no_tlp)}</div>
                <div class="sm:hidden text-xs text-muted">${esc(x.tanggal_reservasi).slice(0,10)}</div>
            </td>
            <td class="p-3 hidden sm:table-cell whitespace-nowrap">${esc(x.tanggal_reservasi).slice(0,10)}</td>
            <td class="p-3 hidden md:table-cell text-xs">
                ${(x.detail_reservasis ?? []).map(d => `${esc(d.barang?.nama_barang)} ×${d.jumlah}`).join('<br>')}
            </td>
            <td class="p-3">${badge(x.status)}</td>
            <td class="p-3 text-right whitespace-nowrap">
                <button onclick="showDetail(${x.id}, allItems)" class="text-ink hover:underline mr-2 text-xs">Detail</button>
                <button onclick="openForm(${x.id})" class="text-wood hover:underline mr-2 text-xs">Edit</button>
                <button onclick="hapus(${x.id})" class="text-red-700 hover:underline text-xs">Hapus</button>
            </td>
        </tr>`).join('')
        : '<tr><td colspan="5" class="p-6 text-center text-muted">Tidak ada reservasi.</td></tr>';
}

// Alias untuk tbody riwayat
const rows_riwayat = { set innerHTML(v) { document.getElementById('rows-riwayat').innerHTML = v; } };

// ── Konfirmasi (acc/tolak) ────────────────────────────────────
let terimaId = null;

function konfirmasi(id, status) {
    if (status === 'Diproses') {
        terimaId = id;
        // Cek apakah sudah dibayar
        const item = allItems.find(x => x.id === id);
        const sudahBayar = item?.sudah_dibayar ?? false;
        const metode = item?.metode_pengiriman ?? null;
        // Set estimasi default
        document.getElementById('estimasi_hari_input').value = item?.estimasi_hari ?? 7;
        // Tampilkan peringatan pembayaran jika non-COD dan belum dibayar
        const warnEl = document.getElementById('terima-warn-bayar');
        if (metode === 'non-cod' && !sudahBayar) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }
        openModal('terimaModal');
    } else {
        if (!confirm(`Tolak reservasi #${id}?`)) return;
        kirimStatus(id, 'Ditolak', null);
    }
}

async function doTerima() {
    const hari = parseInt(document.getElementById('estimasi_hari_input').value, 10) || 7;
    closeModal('terimaModal');
    await kirimStatus(terimaId, 'Diproses', hari);
    terimaId = null;
}

async function kirimStatus(id, status, estimasiHari) {
    try {
        const body = { status };
        if (estimasiHari) body.estimasi_hari = estimasiHari;
        await api('PATCH', `/api/reservasi/${id}/status`, body);
        toast(`Reservasi #${id} ${status === 'Diproses' ? 'diterima' : 'ditolak'}`);
        document.getElementById(`row-p-${id}`)?.remove();
        const idx = allItems.findIndex(x => x.id === id);
        if (idx > -1) allItems[idx].status = status;
        const remaining = allItems.filter(x => x.status === 'Menunggu').length;
        const badgeEl   = document.getElementById('badge-pending');
        if (remaining > 0) {
            badgeEl.textContent = remaining;
        } else {
            badgeEl.classList.add('hidden');
            const tbody = document.getElementById('rows-pending');
            if (tbody) tbody.closest('.bg-white')?.classList.add('hidden');
            document.getElementById('empty-pending')?.classList.remove('hidden');
        }
    } catch(e) { toast(e.message, false); }
}

// ── Detail modal ──────────────────────────────────────────────
function showDetail(id, items) {
    const x = items.find(i => i.id === id);
    if (!x) return;
    const details = x.detail_reservasis ?? [];
    const total = details.reduce((s, d) => s + d.jumlah * Number(d.barang?.harga || 0), 0);
    detailBody.innerHTML = `
        <div class="flex justify-between items-start mb-3">
            <h2 class="font-serif text-xl font-semibold">Reservasi #${x.id}</h2>
            ${badge(x.status)}
        </div>
        <p class="font-medium">${esc(x.pelanggan?.nama)}</p>
        <p class="text-muted">${esc(x.pelanggan?.no_tlp)}</p>
        <p class="text-muted mb-3">${esc(x.pelanggan?.alamat ?? '-')}</p>
        <p class="text-xs text-muted mb-2">Tanggal: ${esc(x.tanggal_reservasi).slice(0,10)}</p>
        ${x.catatan ? `<p class="text-xs text-muted mb-3">Catatan: ${esc(x.catatan)}</p>` : ''}
        ${x.metode_pengiriman === 'non-cod' ? `
        <div class="mb-3 p-3 rounded-xl ${x.sudah_dibayar ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}">
            <p class="text-xs font-semibold ${x.sudah_dibayar ? 'text-green-700' : 'text-red-700'}">
                ${x.sudah_dibayar ? '✓ Sudah Dibayar' : '✗ Belum Dibayar'}
                ${x.tanggal_bayar ? ' · ' + String(x.tanggal_bayar).slice(0,10) : ''}
            </p>
            ${x.bukti_bayar ? `<a href="/storage/${x.bukti_bayar}" target="_blank">
                <img src="/storage/${x.bukti_bayar}" class="w-full max-h-48 object-contain rounded-lg border border-sand mt-2">
            </a>` : '<p class="text-xs text-red-500 mt-1">Belum ada bukti pembayaran</p>'}
        </div>` : `<p class="text-xs text-muted mb-3">Metode: COD</p>`}
        <div class="border-t border-sand">
            ${details.map(d => `
            <div class="flex justify-between py-2 border-b border-sand gap-3">
                <span>${esc(d.barang?.nama_barang)} <span class="text-muted">×${d.jumlah}</span></span>
                <span class="whitespace-nowrap">${rupiah(d.jumlah * Number(d.barang?.harga || 0))}</span>
            </div>`).join('')}
        </div>
        <div class="flex justify-between font-semibold mt-3">
            <span>Perkiraan total</span><span>${rupiah(total)}</span>
        </div>
        <button onclick="closeModal('detailModal')" class="mt-5 w-full px-4 py-2 rounded-lg border border-sand">Tutup</button>`;
    openModal('detailModal');
}

// ── Form CRUD ─────────────────────────────────────────────────
function detailRow(d = {}) {
    return `<div class="flex gap-2 det">
        <select class="d_barang flex-1 min-w-0 px-3 py-2 rounded-lg border border-sand text-sm">
            ${barang.map(b => `<option value="${b.id}" ${b.id == d.barang_id ? 'selected' : ''}>${esc(b.nama_barang)} (stok ${b.stok_barang})</option>`).join('')}
        </select>
        <input type="number" min="1" value="${d.jumlah || 1}" class="d_jumlah w-20 px-3 py-2 rounded-lg border border-sand">
        <button onclick="this.parentElement.remove()" class="text-red-700 px-2">✕</button>
    </div>`;
}
const addDetail = d => details.insertAdjacentHTML('beforeend', detailRow(d));

function openForm(id = null) {
    editId = id;
    const x = allItems.find(i => i.id === id);
    mTitle.textContent = id ? 'Edit Reservasi' : 'Tambah Reservasi';
    pelangganBox.classList.toggle('hidden', !!id);
    f_nama.value = f_tlp.value = f_alamat.value = '';
    f_tgl.value     = x ? String(x.tanggal_reservasi).slice(0,10) : '';
    f_status.value  = x ? x.status : 'Menunggu';
    details.innerHTML = '';
    (x ? (x.detail_reservasis ?? [{}]) : [{}]).forEach(addDetail);
    openModal('modal');
}

async function save() {
    const det = [...document.querySelectorAll('.det')].map(r => ({
        barang_id: +r.querySelector('.d_barang').value,
        jumlah:    +r.querySelector('.d_jumlah').value,
    }));
    const body = { tanggal_reservasi: f_tgl.value, status: f_status.value, details: det };
    if (!editId) Object.assign(body, { nama: f_nama.value, no_tlp: f_tlp.value, alamat: f_alamat.value });
    try {
        await api(editId ? 'PUT' : 'POST', editId ? `/api/reservasi/${editId}` : '/api/reservasi', body);
        closeModal('modal');
        toast('Reservasi tersimpan');
        barang = [];
        loadAll();
        loadRiwayat(page);
    } catch(e) { toast(e.message, false); }
}

async function hapus(id) {
    if (!confirm('Hapus reservasi ini? Stok akan dikembalikan.')) return;
    try {
        await api('DELETE', `/api/reservasi/${id}`);
        toast('Reservasi dihapus');
        barang = [];
        loadAll();
        loadRiwayat(page);
    } catch(e) { toast(e.message, false); }
}

// Init
loadAll();
loadRiwayat(1);

// ── Auto-refresh tiap 30 detik ────────────────────────────────
setInterval(async () => {
    try {
        if (!barang.length) barang = (await api('GET', '/api/barang')).data;
        const r = await api('GET', `/api/reservasi?page=1&per_page=200`);
        const newItems = r.data.data ?? r.data;

        // Cek apakah ada perubahan (pending baru atau bukti bayar baru)
        const oldPendingCount = allItems.filter(x => x.status === 'Menunggu').length;
        const newPendingCount = newItems.filter(x => x.status === 'Menunggu').length;
        const oldBayarCount   = allItems.filter(x => x.sudah_dibayar).length;
        const newBayarCount   = newItems.filter(x => x.sudah_dibayar).length;

        allItems = newItems;
        renderPending();

        // Notifikasi kalau ada bukti bayar baru masuk
        if (newBayarCount > oldBayarCount) {
            toast('💰 Ada bukti pembayaran baru masuk!');
        }
        // Notifikasi kalau ada reservasi baru
        if (newPendingCount > oldPendingCount) {
            toast('🔔 Reservasi baru masuk!');
        }
    } catch(e) {}
}, 30_000);
</script>
@endpush
