<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleUjian" style="font-size: 1.3rem;">Tambah Jadwal Ujian</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Masukkan detail mata kuliah, hari pelaksanaan, waktu, dan ruangan ujian.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="jadwalUjianLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_jadwal_ujian" method="post" id="jadwalUjianForm" data-nav-after-submit="jadwalUjianLink">
        <input type="hidden" name="id_jadwalujian" id="id_jadwalujian">

        <div class="row g-3">
            <div class="col-12">
                <label for="matkulUjian" class="rm-form-label">Mata Kuliah Ujian</label>
                <input class="form-control rm-input" type="text" name="matkul" id="matkulUjian" placeholder="Contoh: Basis Data" required>
            </div>
            <div class="col-12">
                <label for="hariUjian" class="rm-form-label">Hari / Tanggal</label>
                <input class="form-control rm-input" type="text" name="hari" id="hariUjian" placeholder="Contoh: Rabu, 15 Mei" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="mulaiUjian" class="rm-form-label">Jam Mulai Ujian</label>
                <input class="form-control rm-input" type="time" name="mulai" id="mulaiUjian" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="selesaiUjian" class="rm-form-label">Jam Selesai Ujian</label>
                <input class="form-control rm-input" type="time" name="selesai" id="selesaiUjian" required>
            </div>
            <div class="col-12">
                <label for="ruanganUjian" class="rm-form-label">Ruang Ujian</label>
                <input class="form-control rm-input" type="text" name="ruangan" id="ruanganUjian" placeholder="Contoh: Aula Utama / Ruang 204" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="jadwalUjianLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonUjian">Simpan Ujian</button>
        </div>
    </form>
</div>
