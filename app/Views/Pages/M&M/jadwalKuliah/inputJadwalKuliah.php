<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitle" style="font-size: 1.3rem;">Tambah Jadwal Kuliah</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Isi detail mata kuliah, hari, waktu, dan ruang kelas.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="jadwalKuliahLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_jadwal_matkul" method="post" id="jadwalKuliahForm" data-nav-after-submit="jadwalKuliahLink">
        <input type="hidden" name="id_jadwalmatkul" id="id_jadwalmatkul">

        <div class="row g-3">
            <div class="col-12">
                <label for="matkul" class="rm-form-label">Mata Kuliah</label>
                <input class="form-control rm-input" type="text" name="matkul" id="matkul" placeholder="Contoh: Pemrograman Web" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="semester1" class="rm-form-label">Semester</label>
                <input class="form-control rm-input" type="number" min="1" max="14" name="semester" id="semester1" placeholder="Contoh: 4" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="hari" class="rm-form-label">Hari</label>
                <input class="form-control rm-input" type="text" name="hari" id="hari" placeholder="Contoh: Senin" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="mulai" class="rm-form-label">Jam Mulai</label>
                <input class="form-control rm-input" type="time" name="mulai" id="mulai" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="selesai" class="rm-form-label">Jam Selesai</label>
                <input class="form-control rm-input" type="time" name="selesai" id="selesai" required>
            </div>
            <div class="col-12">
                <label for="ruangan" class="rm-form-label">Ruang</label>
                <input class="form-control rm-input" type="text" name="ruangan" id="ruangan" placeholder="Contoh: Lab Komputer 2 / Gedung B-301" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="jadwalKuliahLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButton">Simpan Jadwal</button>
        </div>
    </form>
</div>
