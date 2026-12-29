<!-- Manajemen & Monitoring Hub -->
<div class="rm-page-header">
    <div>
        <h2 class="rm-page-heading"><i class="bi bi-grid-1x2-fill text-primary"></i> Manajemen &amp; Monitoring</h2>
        <p class="rm-page-subtitle">Pilih modul akademik yang ingin Anda kelola hari ini.</p>
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
    <div class="col">
        <a href="#" class="rm-hub-card" id="jadwalKuliahLink" data-nav="jadwalKuliahLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/jadwalKuliah.jpg'); ?>" alt="Jadwal Kuliah" loading="lazy">
                <span class="rm-hub-badge"><?= isset($jadwalmatkuls) ? count($jadwalmatkuls) : 0 ?> Jadwal</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Jadwal Kuliah</h5>
                    <p class="rm-hub-desc">Atur hari, jam, dan ruang perkuliahan mingguan.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="jadwalUjianLink" data-nav="jadwalUjianLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/jadwalUjian.jpg'); ?>" alt="Jadwal Ujian" loading="lazy">
                <span class="rm-hub-badge"><?= isset($jadwalujians) ? count($jadwalujians) : 0 ?> Ujian</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Jadwal Ujian</h5>
                    <p class="rm-hub-desc">Pantau jadwal UTS, UAS, dan ruang ujian Anda.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="belajarLink" data-nav="belajarLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/jadwalBelajar.jpg'); ?>" alt="Jadwal Belajar" loading="lazy">
                <span class="rm-hub-badge"><?= isset($belajar) ? count($belajar) : 0 ?> Sesi</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Jadwal Belajar</h5>
                    <p class="rm-hub-desc">Rencanakan sesi belajar mandiri dan catatan fokus.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="mataKuliahLink" data-nav="mataKuliahLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/mataKuliah.jpg'); ?>" alt="Mata Kuliah" loading="lazy">
                <span class="rm-hub-badge"><?= isset($matkuls) ? count($matkuls) : 0 ?> Matkul</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Mata Kuliah</h5>
                    <p class="rm-hub-desc">Kelola mata kuliah, arsip materi PDF, dan catatan.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="tugasLink" data-nav="tugasLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/tugas.jpg'); ?>" alt="Tugas" loading="lazy">
                <span class="rm-hub-badge"><?= isset($tugass) ? count($tugass) : 0 ?> Tugas</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Tugas</h5>
                    <p class="rm-hub-desc">Catat detail tugas, tenggat waktu, dan lampiran file.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="timeLineLink" data-nav="timeLineLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/timelineTugas.jpg'); ?>" alt="Timeline Tugas" loading="lazy">
                <span class="rm-hub-badge"><?= isset($timelinetugas) ? count($timelinetugas) : 0 ?> Item</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Timeline Tugas</h5>
                    <p class="rm-hub-desc">Visualisasi deadline tugas dalam tampilan kalender.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="todoListMMLink" data-nav="todoListMMLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/todoList.jpg'); ?>" alt="To-Do List" loading="lazy">
                <span class="rm-hub-badge"><?= isset($todolistuser) ? count($todolistuser) : 0 ?> To-Do</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">To-Do List</h5>
                    <p class="rm-hub-desc">Daftar tugas harian dengan status prioritas &amp; selesai.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>
</div>
