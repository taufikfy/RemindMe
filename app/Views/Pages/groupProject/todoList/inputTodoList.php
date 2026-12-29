<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleTodolistgroup" style="font-size: 1.3rem;">Tambah To-Do List Group</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Catat item pekerjaan kelompok dan penanggung jawabnya.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="todoListLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_todolistgroup" method="post" id="todolistgroupForm" data-nav-after-submit="todoListLink">
        <input type="hidden" name="id_todolistgroup" id="id_todolistgroup">
        <input type="hidden" name="selesai" value="0">

        <div class="row g-3">
            <div class="col-12">
                <label for="catatanTodolistgroup" class="rm-form-label">Judul Tugas Tim</label>
                <input class="form-control rm-input" type="text" name="catatan" id="catatanTodolistgroup" placeholder="Contoh: Desain wireframe halaman utama" required>
            </div>
            <div class="col-12">
                <label for="keteranganTodolistgroup" class="rm-form-label">Detail / Keterangan</label>
                <textarea class="form-control rm-input" rows="3" name="keterangan" id="keteranganTodolistgroup" placeholder="Rincian pekerjaan atau catatan pembagian tim..." required></textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="priorityTodolistgroup" name="priority" value="1">
                    <label class="form-check-label fw-semibold small" for="priorityTodolistgroup">
                        <i class="bi bi-star-fill text-warning me-1"></i>Tampilkan di Group Priority List (Home)
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="todoListLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonTodolistgrup">Simpan</button>
        </div>
    </form>
</div>
