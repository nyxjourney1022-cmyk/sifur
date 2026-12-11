<?php $__env->startSection('title', 'Kerajinan Daerah'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-5">
    <p class="text-sm text-muted"><?php echo e($items->count()); ?> kecamatan terdaftar</p>
    <button onclick="openForm()"
            class="px-4 py-2 rounded-lg bg-wood hover:bg-wood-dark text-white text-sm font-medium">
        + Tambah Kecamatan
    </button>
</div>

<div class="bg-white rounded-xl border border-sand overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead class="bg-sand/60 text-left">
            <tr>
                <th class="p-3">Kecamatan</th>
                <th class="p-3">Kerajinan Utama</th>
                <th class="p-3 hidden md:table-cell">Bahan</th>
                <th class="p-3">Warna</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-sand">
                <td class="p-3 font-medium"><?php echo e($item->kecamatan); ?></td>
                <td class="p-3">
                    <div><?php echo e($item->kerajinan_utama); ?></div>
                    <?php if($item->tagline): ?><div class="text-xs text-muted"><?php echo e($item->tagline); ?></div><?php endif; ?>
                </td>
                <td class="p-3 hidden md:table-cell text-muted"><?php echo e($item->bahan_utama ?? '—'); ?></td>
                <td class="p-3">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full border border-sand shrink-0" style="background:<?php echo e($item->warna); ?>"></span>
                        <span class="text-xs text-muted"><?php echo e($item->warna); ?></span>
                    </div>
                </td>
                <td class="p-3">
                    <button onclick="toggleStatus(<?php echo e($item->id); ?>, this)"
                            class="px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($item->aktif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                        <?php echo e($item->aktif ? 'Aktif' : 'Nonaktif'); ?>

                    </button>
                </td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('kerajinan.show', $item->slug)); ?>" target="_blank"
                       class="text-muted hover:text-ink mr-2 text-xs">Preview</a>
                    <button onclick="openForm(<?php echo e($item->id); ?>)" class="text-wood hover:underline mr-2 text-xs">Edit</button>
                    <button onclick="hapus(<?php echo e($item->id); ?>)" class="text-red-700 hover:underline text-xs">Hapus</button>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="p-8 text-center text-muted">Belum ada data. Tambahkan kecamatan pertama.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div id="modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-5 w-full max-w-2xl max-h-[90vh] overflow-y-auto text-sm">
        <h2 id="mTitle" class="font-serif text-xl font-semibold mb-5"></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Kecamatan *</label>
                <input id="f_kecamatan" placeholder="Tahunan" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Kerajinan Utama *</label>
                <input id="f_kerajinan" placeholder="Kursi Ukir Jati" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-muted mb-1">Tagline</label>
                <input id="f_tagline" placeholder="Pusat Ukiran Kayu Jepara" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-muted mb-1">Deskripsi Singkat * <span class="text-muted font-normal">(tampil di panel peta)</span></label>
                <textarea id="f_singkat" rows="2" class="w-full px-3 py-2 rounded-lg border border-sand resize-none" placeholder="Max 500 karakter"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-muted mb-1">Deskripsi Lengkap <span class="text-muted font-normal">(halaman detail)</span></label>
                <textarea id="f_lengkap" rows="4" class="w-full px-3 py-2 rounded-lg border border-sand resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Bahan Utama</label>
                <input id="f_bahan" placeholder="Kayu Jati" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Sejak</label>
                <input id="f_sejak" placeholder="Abad ke-15" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Produk Unggulan</label>
                <input id="f_produk" placeholder="Kursi, Meja, Lemari" class="w-full px-3 py-2 rounded-lg border border-sand">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Warna Polygon Peta</label>
                <div class="flex items-center gap-2">
                    <input type="color" id="f_warna" value="#8A5A3B" class="h-9 w-16 rounded border border-sand cursor-pointer">
                    <span class="text-xs text-muted">Warna wilayah di peta</span>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Foto Utama</label>
                <input type="file" id="f_foto" accept="image/*" onchange="previewFoto(this)"
                       class="w-full text-sm file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-wood/10 file:text-wood">
                <img id="f_foto_preview" class="hidden mt-2 w-full h-28 object-cover rounded-lg">
            </div>
            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="f_aktif" checked class="accent-wood w-4 h-4">
                <label for="f_aktif" class="text-sm font-medium text-ink cursor-pointer">Tampilkan di peta</label>
            </div>
        </div>
        <div class="flex justify-end gap-2 mt-5">
            <button onclick="closeModal('modal')" class="px-4 py-2 rounded-lg border border-sand">Batal</button>
            <button onclick="save()" class="px-4 py-2 rounded-lg bg-wood text-white font-medium">Simpan</button>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const items = <?php echo json_encode($items->keyBy('id')); ?>;
let editId = null;

function previewFoto(input) {
    const img = document.getElementById('f_foto_preview');
    if (input.files?.[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
    } else {
        img.classList.add('hidden');
    }
}

function openForm(id = null) {
    editId = id;
    const x = id ? items[id] : null;
    mTitle.textContent = id ? 'Edit Data Kerajinan' : 'Tambah Data Kerajinan';

    document.getElementById('f_kecamatan').value = x?.kecamatan ?? '';
    document.getElementById('f_kerajinan').value = x?.kerajinan_utama ?? '';
    document.getElementById('f_tagline').value   = x?.tagline ?? '';
    document.getElementById('f_singkat').value   = x?.deskripsi_singkat ?? '';
    document.getElementById('f_lengkap').value   = x?.deskripsi_lengkap ?? '';
    document.getElementById('f_bahan').value     = x?.bahan_utama ?? '';
    document.getElementById('f_sejak').value     = x?.sejak ?? '';
    document.getElementById('f_produk').value    = x?.produk_unggulan ?? '';
    document.getElementById('f_warna').value     = x?.warna ?? '#8A5A3B';
    document.getElementById('f_aktif').checked   = x ? (x.aktif == 1) : true;
    document.getElementById('f_foto').value      = '';
    document.getElementById('f_foto_preview').classList.add('hidden');
    openModal('modal');
}

async function save() {
    const fd = new FormData();
    fd.append('kecamatan',         document.getElementById('f_kecamatan').value);
    fd.append('kerajinan_utama',   document.getElementById('f_kerajinan').value);
    fd.append('tagline',           document.getElementById('f_tagline').value);
    fd.append('deskripsi_singkat', document.getElementById('f_singkat').value);
    fd.append('deskripsi_lengkap', document.getElementById('f_lengkap').value);
    fd.append('bahan_utama',       document.getElementById('f_bahan').value);
    fd.append('sejak',             document.getElementById('f_sejak').value);
    fd.append('produk_unggulan',   document.getElementById('f_produk').value);
    fd.append('warna',             document.getElementById('f_warna').value);
    fd.append('aktif',             document.getElementById('f_aktif').checked ? '1' : '0');
    const foto = document.getElementById('f_foto').files[0];
    if (foto) fd.append('foto_utama', foto);

    try {
        await api(editId ? 'PUT' : 'POST',
            editId ? `/admin/kerajinan/${editId}` : '/admin/kerajinan', fd);
        closeModal('modal');
        toast('Data kerajinan tersimpan');
        setTimeout(() => location.reload(), 700);
    } catch(e) { toast(e.message, false); }
}

async function hapus(id) {
    if (!confirm('Hapus data kerajinan ini?')) return;
    try {
        await api('DELETE', `/admin/kerajinan/${id}`);
        toast('Data dihapus');
        setTimeout(() => location.reload(), 700);
    } catch(e) { toast(e.message, false); }
}

async function toggleStatus(id, btn) {
    try {
        const res = await api('PATCH', `/admin/kerajinan/${id}/toggle`);
        const aktif = res.aktif;
        btn.textContent = aktif ? 'Aktif' : 'Nonaktif';
        btn.className = `px-2 py-0.5 rounded-full text-xs font-medium ${aktif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`;
        toast(aktif ? 'Ditampilkan di peta' : 'Disembunyikan dari peta');
    } catch(e) { toast(e.message, false); }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/admin/kerajinan.blade.php ENDPATH**/ ?>