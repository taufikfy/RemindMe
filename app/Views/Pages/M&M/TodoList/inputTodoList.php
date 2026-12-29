<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleTodolistuser" style="font-size: 1.3rem;">Tambah To-Do List</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Tambahkan item baru ke daftar to-do pribadi Anda.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="todoListMMLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_todolistuser" method="post" id="todolistuserForm" data-nav-after-submit="todoListMMLink">
        <input type="hidden" name="id_todolistuser" id="id_todolistuser">
        <input type="hidden" name="selesaiUser" id="selesaiTodolistuser" value="0">

        <div class="row g-3">
            <div class="col-12">
                <label for="catatanTodolistuser" class="rm-form-label">Judul To-Do</label>
                <input class="form-control rm-input" type="text" name="catatan" id="catatanTodolistuser" placeholder="Contoh: Kerjakan latihan algoritma" required>
            </div>
            <div class="col-12">
                <label for="keteranganTodolistuser" class="rm-form-label">Detail / Keterangan</label>
                <textarea class="form-control rm-input" rows="3" name="keterangan" id="keteranganTodolistuser" placeholder="Catatan tambahan atau langkah pengerjaan..." required></textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="priorityTodolistuser" name="priorityUser" value="1">
                    <label class="form-check-label fw-semibold small" for="priorityTodolistuser">
                        <i class="bi bi-star-fill text-warning me-1"></i>Tampilkan di Priority List (Home)
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="todoListMMLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonTodolistuser">Simpan</button>
        </div>
    </form>
</div>
