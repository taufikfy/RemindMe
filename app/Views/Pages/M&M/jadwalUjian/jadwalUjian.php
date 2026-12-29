<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-journal-check text-primary"></i> Jadwal Ujian</h2>
        <p class="rm-page-subtitle">Pantau seluruh jadwal ujian tengah dan akhir semester Anda.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createJadwalUjianBtn">
        <i class="bi bi-plus-lg"></i> Tambah Ujian
    </button>
</div>

<?php if (!empty($jadwalujians)): ?>
    <div class="row g-3">
        <?php foreach ($jadwalujians as $item): ?>
            <div class="col-12 col-md-6">
                <div class="rm-schedule-card">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="rm-badge rm-badge-amber"><i class="bi bi-calendar-event"></i> <?= esc($item['hari']) ?></span>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-rm-icon editJadwalUjianBtn" data-id="<?= esc($item['id_jadwalujian']) ?>" title="Edit jadwal ujian" aria-label="Edit jadwal ujian">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('StudentPlanning/delete_jadwal_ujian') ?>" method="post" class="d-inline" data-nav-after-submit="jadwalUjianLink" data-confirm="Apakah Anda yakin ingin menghapus jadwal ujian ini?">
                                <input type="hidden" name="id_jadwalujian" value="<?= esc($item['id_jadwalujian']) ?>">
                                <button type="submit" class="btn-rm-icon danger" title="Hapus jadwal ujian" aria-label="Hapus jadwal ujian">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="rm-time-block" style="background: var(--rm-warning-soft); border-color: #fde68a; color: #b45309;">
                            <div class="time-start"><?= esc($item['mulai']) ?></div>
                            <div class="time-divider">s/d</div>
                            <div class="time-end"><?= esc($item['selesai']) ?></div>
                        </div>
                        <div class="min-w-0">
                            <h5 class="fw-bold mb-1" style="color: var(--rm-text);"><?= esc($item['matkul']) ?></h5>
                            <div class="mt-2">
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
        <div class="rm-empty-icon" style="background: var(--rm-warning-soft); color: var(--rm-warning);"><i class="bi bi-journal-check"></i></div>
        <div class="rm-empty-title">Belum ada Jadwal Ujian</div>
        <p class="rm-empty-text">Catat jadwal ujian Anda di sini agar persiapan belajar lebih matang.</p>
        <button type="button" class="btn-rm-primary" id="createJadwalUjianEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal Ujian
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        function resetJadwalUjianForm() {
            document.getElementById('id_jadwalujian').value = '';
            document.getElementById('matkulUjian').value = '';
            document.getElementById('hariUjian').value = '';
            document.getElementById('mulaiUjian').value = '';
            document.getElementById('selesaiUjian').value = '';
            document.getElementById('ruanganUjian').value = '';
        }

        function openCreateUjian() {
            resetJadwalUjianForm();
            document.getElementById('jadwalUjianForm').action = '/StudentPlanning/input_jadwal_ujian';
            document.getElementById('formTitleUjian').innerText = 'Tambah Jadwal Ujian';
            document.getElementById('submitButtonUjian').innerText = 'Simpan Ujian';
            window.navigateTo('createJadwalUjian');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createJadwalUjianBtn')?.addEventListener('click', openCreateUjian);
            document.getElementById('createJadwalUjianEmptyBtn')?.addEventListener('click', openCreateUjian);

            document.querySelectorAll('.editJadwalUjianBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_jadwal_ujian/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_jadwalujian').value = data.id_jadwalujian;
                            document.getElementById('matkulUjian').value = data.matkul;
                            document.getElementById('hariUjian').value = data.hari;
                            document.getElementById('mulaiUjian').value = data.mulai;
                            document.getElementById('selesaiUjian').value = data.selesai;
                            document.getElementById('ruanganUjian').value = data.ruangan;
                            document.getElementById('jadwalUjianForm').action = '/StudentPlanning/update_jadwal_ujian';
                            document.getElementById('formTitleUjian').innerText = 'Edit Jadwal Ujian';
                            document.getElementById('submitButtonUjian').innerText = 'Update Ujian';
                            window.navigateTo('createJadwalUjian');
                        });
                });
            });
        });
    })();
</script>
