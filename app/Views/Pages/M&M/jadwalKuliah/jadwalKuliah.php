<?php
    $uniqueDays = [];
    foreach ($jadwalmatkuls as $j) {
        $d = trim((string) ($j['hari'] ?? ''));
        if ($d !== '' && !in_array($d, $uniqueDays, true)) {
            $uniqueDays[] = $d;
        }
    }
?>
<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-clock-history text-primary"></i> Jadwal Kuliah</h2>
        <p class="rm-page-subtitle">Daftar jadwal perkuliahan aktif Anda setiap minggu.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createJadwalKuliahBtn">
        <i class="bi bi-plus-lg"></i> Tambah Jadwal
    </button>
</div>

<?php if (!empty($jadwalmatkuls)): ?>
    <div class="rm-filter-bar">
        <div class="rm-filter-pills" id="jadwalDayFilters">
            <button type="button" class="rm-filter-pill active" data-day="all">Semua Hari</button>
            <?php foreach ($uniqueDays as $day): ?>
                <button type="button" class="rm-filter-pill" data-day="<?= esc(strtolower($day)) ?>"><?= esc($day) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="rm-search-wrap">
            <i class="bi bi-search"></i>
            <input type="search" id="jadwalSearchInput" class="form-control rm-input" placeholder="Cari mata kuliah atau ruang...">
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($jadwalmatkuls as $item): ?>
            <?php
                $dayKey = strtolower(trim((string) ($item['hari'] ?? '')));
                $searchKey = strtolower(($item['matkul'] ?? '') . ' ' . ($item['ruangan'] ?? '') . ' ' . ($item['hari'] ?? ''));
            ?>
            <div class="col-12 col-md-6 jadwal-filter-item" data-day="<?= esc($dayKey) ?>" data-search="<?= esc($searchKey) ?>">
                <div class="rm-schedule-card">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="rm-badge rm-badge-green"><i class="bi bi-calendar-week"></i> <?= esc($item['hari']) ?></span>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-rm-icon editJadwalBtn" data-id="<?= esc($item['id_jadwalmatkul']) ?>" title="Edit jadwal" aria-label="Edit jadwal">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('StudentPlanning/delete_jadwal_matkul') ?>" method="post" class="d-inline" data-nav-after-submit="jadwalKuliahLink" data-confirm="Apakah Anda yakin ingin menghapus jadwal kuliah ini?">
                                <input type="hidden" name="id_jadwalmatkul" value="<?= esc($item['id_jadwalmatkul']) ?>">
                                <button type="submit" class="btn-rm-icon danger" title="Hapus jadwal" aria-label="Hapus jadwal">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="rm-time-block">
                            <div class="time-start"><?= esc($item['mulai']) ?></div>
                            <div class="time-divider">s/d</div>
                            <div class="time-end"><?= esc($item['selesai']) ?></div>
                        </div>
                        <div class="min-w-0">
                            <h5 class="fw-bold mb-1" style="color: var(--rm-text);"><?= esc($item['matkul']) ?></h5>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="rm-badge rm-badge-gray"><i class="bi bi-mortarboard"></i> Semester <?= esc($item['semester']) ?></span>
                                <span class="rm-badge rm-badge-teal"><i class="bi bi-geo-alt"></i> Ruang <?= esc($item['ruangan']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="rm-empty-state">
        <div class="rm-empty-icon"><i class="bi bi-clock-history"></i></div>
        <div class="rm-empty-title">Belum ada Jadwal Kuliah</div>
        <p class="rm-empty-text">Tambahkan jadwal mata kuliah Anda agar mudah memantau jam dan ruangan kelas.</p>
        <button type="button" class="btn-rm-primary" id="createJadwalKuliahEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal Kuliah
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        let activeDay = 'all';

        function applyJadwalFilter() {
            const q = (document.getElementById('jadwalSearchInput')?.value || '').trim().toLowerCase();
            document.querySelectorAll('.jadwal-filter-item').forEach(el => {
                const matchDay = activeDay === 'all' || el.dataset.day === activeDay;
                const matchQ = q === '' || (el.dataset.search || '').includes(q);
                el.classList.toggle('d-none', !(matchDay && matchQ));
            });
        }

        function resetJadwalKuliahForm() {
            document.getElementById('id_jadwalmatkul').value = '';
            document.getElementById('matkul').value = '';
            document.getElementById('semester1').value = '';
            document.getElementById('hari').value = '';
            document.getElementById('mulai').value = '';
            document.getElementById('selesai').value = '';
            document.getElementById('ruangan').value = '';
        }

        function openCreateJadwal() {
            resetJadwalKuliahForm();
            document.getElementById('jadwalKuliahForm').action = '/StudentPlanning/input_jadwal_matkul';
            document.getElementById('formTitle').innerText = 'Tambah Jadwal Kuliah';
            document.getElementById('submitButton').innerText = 'Simpan Jadwal';
            window.navigateTo('createJadwalKuliah');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createJadwalKuliahBtn')?.addEventListener('click', openCreateJadwal);
            document.getElementById('createJadwalKuliahEmptyBtn')?.addEventListener('click', openCreateJadwal);

            document.querySelectorAll('#jadwalDayFilters .rm-filter-pill').forEach(pill => {
                pill.addEventListener('click', function () {
                    document.querySelectorAll('#jadwalDayFilters .rm-filter-pill').forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeDay = this.dataset.day || 'all';
                    applyJadwalFilter();
                });
            });
            document.getElementById('jadwalSearchInput')?.addEventListener('input', applyJadwalFilter);

            document.querySelectorAll('.editJadwalBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_jadwal_matkul/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_jadwalmatkul').value = data.id_jadwalmatkul;
                            document.getElementById('matkul').value = data.matkul;
                            document.getElementById('semester1').value = data.semester;
                            document.getElementById('hari').value = data.hari;
                            document.getElementById('mulai').value = data.mulai;
                            document.getElementById('selesai').value = data.selesai;
                            document.getElementById('ruangan').value = data.ruangan;
                            document.getElementById('jadwalKuliahForm').action = '/StudentPlanning/update_jadwal_matkul';
                            document.getElementById('formTitle').innerText = 'Edit Jadwal Kuliah';
                            document.getElementById('submitButton').innerText = 'Update Jadwal';
                            window.navigateTo('createJadwalKuliah');
                        });
                });
            });
        });
    })();
</script>
