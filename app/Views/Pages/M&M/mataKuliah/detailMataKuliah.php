<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="mataKuliahLink">
                <i class="bi bi-arrow-left"></i> Kembali ke Mata Kuliah
            </button>
        </div>
        <h2 class="rm-page-heading">
            <i class="bi bi-folder2-open text-primary"></i>
            <span id="detailMatkulTitle">Materi Mata Kuliah</span>
        </h2>
        <p class="rm-page-subtitle">Daftar dokumen materi PDF yang tersimpan untuk mata kuliah ini.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-rm-danger-soft" onclick="resetMateri()">
            <i class="bi bi-trash"></i> Reset Semua
        </button>
        <button type="button" class="btn-rm-primary" data-nav="inputDetailMataKuliahLink">
            <i class="bi bi-cloud-arrow-up"></i> Upload Materi
        </button>
    </div>
</div>

<div class="rm-card" id="materiSection">
    <div class="rm-card-body">
        <div id="materiContent">
            <!-- Data materi dimuat secara dinamis -->
        </div>
    </div>
</div>
