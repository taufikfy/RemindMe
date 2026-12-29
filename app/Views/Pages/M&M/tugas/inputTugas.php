<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleTugas" style="font-size: 1.3rem;">Tambah Tugas</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Lengkapi detail tugas, mata kuliah terkait, deadline, dan berkas lampiran (opsional).</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="tugasLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_tugas" method="post" id="tugasForm" enctype="multipart/form-data" data-nav-after-submit="tugasLink">
        <input type="hidden" name="id_tugas" id="id_tugas">

        <div class="row g-3">
            <div class="col-12 col-sm-7">
                <label for="namatugas" class="rm-form-label">Nama Tugas</label>
                <input class="form-control rm-input" type="text" id="namatugas" name="namatugas" placeholder="Contoh: Makalah Sistem Operasi" required>
            </div>
            <div class="col-12 col-sm-5">
                <label for="tugasIdMatkul" class="rm-form-label">Mata Kuliah</label>
                <select class="form-select rm-input" name="id_matkul" id="tugasIdMatkul">
                    <?php if (!empty($matkuls)): ?>
                        <?php foreach ($matkuls as $m): ?>
                            <option value="<?= esc($m['id_matkul']) ?>"><?= esc($m['matkul']) ?> (Sem <?= esc($m['semester']) ?>)</option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="1">Umum</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-12">
                <label for="deskripsiTugas" class="rm-form-label">Deskripsi Tugas</label>
                <textarea class="form-control rm-input" rows="4" id="deskripsiTugas" name="deskripsi" placeholder="Jelaskan ketentuan atau catatan tugas..." required></textarea>
            </div>
            <div class="col-12 col-sm-6">
                <label for="deadlineTugas" class="rm-form-label">Tenggat Waktu</label>
                <input class="form-control rm-input" id="deadlineTugas" type="date" name="deadline" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="jamTugas" class="rm-form-label">Jam Pengumpulan</label>
                <input class="form-control rm-input" id="jamTugas" type="time" name="jam" required>
            </div>
            <div class="col-12">
                <label for="fileTugas" class="rm-form-label">Upload File Lampiran (Opsional, maks. 10 MB)</label>
                <input class="form-control rm-input" id="fileTugas" type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip,.rar,.jpg,.jpeg,.png,.webp">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="reset" class="btn-rm-outline">Reset</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonTugas">Simpan Tugas</button>
        </div>
    </form>
</div>
