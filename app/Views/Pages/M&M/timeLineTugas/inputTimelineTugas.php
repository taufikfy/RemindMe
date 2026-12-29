<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleTimelinetugas" style="font-size: 1.3rem;">Tambah Timeline Tugas</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Tambahkan deadline tugas untuk ditandai pada kalender bulanan.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="timeLineLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_timelinetugas" method="post" id="timelinetugasForm" data-nav-after-submit="timeLineLink">
        <input type="hidden" name="id_timelinetugas" id="id_timelinetugas">

        <div class="row g-3">
            <div class="col-12">
                <label for="matkulTimelinetugas" class="rm-form-label">Mata Kuliah</label>
                <input class="form-control rm-input" type="text" name="matkul" id="matkulTimelinetugas" placeholder="Contoh: Jaringan Komputer" required>
            </div>
            <div class="col-12">
                <label for="deskripsiTimelinetugas" class="rm-form-label">Deskripsi</label>
                <textarea class="form-control rm-input" rows="3" name="deskripsi" id="deskripsiTimelinetugas" placeholder="Detail singkat tugas..." required></textarea>
            </div>
            <div class="col-12">
                <label for="deadlineTimelinetugas" class="rm-form-label">Deadline</label>
                <input class="form-control rm-input" type="date" name="deadline" id="deadlineTimelinetugas" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="timeLineLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonTimelinetugas">Simpan</button>
        </div>
    </form>
</div>
