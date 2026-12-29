<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleBelajar" style="font-size: 1.3rem;">Tambah Jadwal Belajar</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Atur tanggal, waktu, aktivitas, dan catatan target belajar Anda.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="belajarLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_belajar" method="post" id="belajarForm" data-nav-after-submit="belajarLink">
        <input type="hidden" name="id_belajar" id="id_belajar">

        <div class="row g-3">
            <div class="col-12 col-sm-6">
                <label for="dateBelajar" class="rm-form-label">Tanggal</label>
                <input class="form-control rm-input" type="date" name="date" id="dateBelajar" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="timeBelajar" class="rm-form-label">Waktu</label>
                <input class="form-control rm-input" type="time" name="time" id="timeBelajar" required>
            </div>
            <div class="col-12">
                <label for="activityBelajar" class="rm-form-label">Aktivitas Belajar</label>
                <input class="form-control rm-input" type="text" name="activity" id="activityBelajar" placeholder="Contoh: Review Bab 4 Struktur Data" required>
            </div>
            <div class="col-12">
                <label for="notesBelajar" class="rm-form-label">Catatan</label>
                <textarea class="form-control rm-input" rows="3" name="notes" id="notesBelajar" placeholder="Target atau poin penting yang perlu dipelajari..."></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="belajarLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonBelajar">Simpan</button>
        </div>
    </form>
</div>
