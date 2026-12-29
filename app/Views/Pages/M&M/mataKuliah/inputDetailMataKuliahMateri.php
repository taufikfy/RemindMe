<div class="rm-form-card" id="formMateri">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="font-size: 1.3rem;">Upload Materi Kuliah</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Unggah file materi dalam format PDF untuk disimpan pada mata kuliah terpilih.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="detailMataKuliahLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form id="materiForm" action="<?= base_url('StudentPlanning/input_materi') ?>" method="post" enctype="multipart/form-data" data-nav-after-submit="detailMataKuliahLink">
        <input type="hidden" name="id_materi" id="id_materi">
        <input type="hidden" name="matkul_id" id="matkul_id" required>

        <div class="mb-3">
            <label for="materi" class="rm-form-label">File Materi (PDF)</label>
            <input class="form-control rm-input" type="file" name="materi" accept=".pdf" id="materi" required>
            <div class="form-text">Hanya mendukung berkas dokumen <code>.pdf</code>.</div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="detailMataKuliahLink">Batal</button>
            <button type="submit" class="btn-rm-primary">
                <i class="bi bi-cloud-arrow-up"></i> Upload
            </button>
        </div>
    </form>
</div>
