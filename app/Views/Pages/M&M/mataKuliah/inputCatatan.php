<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleCatatan" style="font-size: 1.3rem;">Tambah Catatan Kuliah</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Catat poin penting, rangkuman materi, atau referensi tambahan.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="catatanLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_catatan" method="post" id="catatanForm" data-nav-after-submit="catatanLink">
        <input type="hidden" name="id_catatan" id="id_catatan">
        <input type="hidden" name="id_matkul" id="catatanIdMatkul">

        <div class="mb-3">
            <label for="catatanMatkul" class="rm-form-label">Isi Catatan</label>
            <textarea class="form-control rm-input" rows="6" name="catatan" id="catatanMatkul" placeholder="Tuliskan catatan kuliah di sini..." required></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="catatanLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonCatatan">Simpan Catatan</button>
        </div>
    </form>
</div>
