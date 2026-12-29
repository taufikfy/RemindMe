<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleProject" style="font-size: 1.3rem;">Tambah Project</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Atur nama proyek kelompok, status progres, dan target deadline.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="projectLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form id="projectForm" action="/StudentPlanning/input_project" method="post" data-nav-after-submit="projectLink">
        <input type="hidden" name="id_project" id="id_project">

        <div class="row g-3">
            <div class="col-12">
                <label for="projectProject" class="rm-form-label">Nama Project</label>
                <input class="form-control rm-input" type="text" name="project" id="projectProject" placeholder="Contoh: Aplikasi E-Learning Kampus" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="statusProject" class="rm-form-label">Status</label>
                <select class="form-select rm-input" name="status" id="statusProject">
                    <option value="not_started">Not Started</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
            </div>
            <div class="col-12 col-sm-6">
                <label for="deadlineProject" class="rm-form-label">Deadline</label>
                <input class="form-control rm-input" type="date" name="deadline" id="deadlineProject" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="projectLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonProject">Simpan Project</button>
        </div>
    </form>
</div>
