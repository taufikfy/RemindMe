<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="font-size: 1.3rem;">Tambah Mata Kuliah</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Tambahkan mata kuliah baru beserta cover opsional dan semesternya.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="mataKuliahLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="<?= base_url('StudentPlanning/input_matkul') ?>" method="post" enctype="multipart/form-data" id="matkulForm" data-nav-after-submit="mataKuliahLink">
        <div class="row g-3">
            <div class="col-12">
                <label for="gambarInput" class="rm-form-label">Gambar Sampul (Opsional)</label>
                <div class="p-3 rounded-4 text-center mb-2" style="background: var(--rm-surface-muted); border: 1.5px dashed var(--rm-border-strong);">
                    <img id="gambarPreview" src="<?= base_url('assets/images/kelas.svg') ?>" alt="Pratinjau Gambar" style="max-height: 150px; border-radius: 12px; object-fit: cover;">
                </div>
                <input id="gambarInput" name="gambar" class="form-control rm-input" type="file" accept="image/*">
            </div>
            <div class="col-12 col-sm-8">
                <label for="inputNamaMatkul" class="rm-form-label">Nama Mata Kuliah</label>
                <input id="inputNamaMatkul" name="matkul" class="form-control rm-input" type="text" placeholder="Contoh: Rekayasa Perangkat Lunak" required>
            </div>
            <div class="col-12 col-sm-4">
                <label for="inputSemesterMatkul" class="rm-form-label">Semester</label>
                <input id="inputSemesterMatkul" name="semester" class="form-control rm-input" type="number" min="1" max="14" placeholder="Contoh: 5" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="mataKuliahLink">Batal</button>
            <button type="submit" class="btn-rm-primary">Simpan Mata Kuliah</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('gambarInput')?.addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('gambarPreview');
        if (!preview) return;

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '<?= base_url('assets/images/kelas.svg') ?>';
        }
    });
</script>
