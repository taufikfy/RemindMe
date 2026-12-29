<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-book-half text-primary"></i> Jadwal Belajar</h2>
        <p class="rm-page-subtitle">Rencanakan sesi belajar mandiri dan catat materi yang ingin dikuasai.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-rm-ai" id="aiStudyPlanBtn">
            <i class="bi bi-stars"></i> AI Smart Study Planner
        </button>
        <button type="button" class="btn-rm-primary" id="createBelajarBtn">
            <i class="bi bi-plus-lg"></i> Tambah Sesi Belajar
        </button>
    </div>
</div>

<?php if (!empty($belajar)): ?>
    <div class="rm-table-card">
        <div class="table-responsive">
            <table class="rm-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Aktivitas</th>
                        <th>Catatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($belajar as $item): ?>
                        <tr>
                            <td><span class="rm-badge rm-badge-green"><i class="bi bi-calendar3"></i> <?= esc($item['date']) ?></span></td>
                            <td class="fw-semibold" style="font-variant-numeric: tabular-nums;"><?= esc($item['time']) ?></td>
                            <td class="fw-semibold"><?= esc($item['activity']) ?></td>
                            <td style="color: var(--rm-text-secondary);"><?= esc($item['notes']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn-rm-icon editBelajarBtn" data-id="<?= esc($item['id_belajar']) ?>" title="Edit" aria-label="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_belajar') ?>" method="post" class="d-inline" data-nav-after-submit="belajarLink" data-confirm="Apakah Anda yakin ingin menghapus jadwal belajar ini?">
                                        <input type="hidden" name="id_belajar" value="<?= esc($item['id_belajar']) ?>">
                                        <button type="submit" class="btn-rm-icon danger" title="Hapus" aria-label="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="rm-empty-state">
        <div class="rm-empty-icon"><i class="bi bi-book-half"></i></div>
        <div class="rm-empty-title">Belum ada Jadwal Belajar</div>
        <p class="rm-empty-text">Buat jadwal belajar mandiri agar target akademik Anda tercapai secara konsisten.</p>
        <button type="button" class="btn-rm-primary" id="createBelajarEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Sesi Belajar
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        function resetBelajarForm() {
            document.getElementById('id_belajar').value = '';
            document.getElementById('dateBelajar').value = '';
            document.getElementById('timeBelajar').value = '';
            document.getElementById('activityBelajar').value = '';
            document.getElementById('notesBelajar').value = '';
        }

        function openCreateBelajar() {
            resetBelajarForm();
            document.getElementById('belajarForm').action = '/StudentPlanning/input_belajar';
            document.getElementById('formTitleBelajar').innerText = 'Tambah Jadwal Belajar';
            document.getElementById('submitButtonBelajar').innerText = 'Simpan';
            window.navigateTo('inputBelajarLink');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createBelajarBtn')?.addEventListener('click', openCreateBelajar);
            document.getElementById('createBelajarEmptyBtn')?.addEventListener('click', openCreateBelajar);

            // Feature 2: AI Smart Study Planner
            document.getElementById('aiStudyPlanBtn')?.addEventListener('click', function () {
                const formHtml = `
                    <p class="small mb-3" style="color: var(--rm-text-secondary);">
                        AI akan membaca seluruh <strong>Jadwal Kuliah</strong>, <strong>Jadwal Ujian</strong>, dan <strong>Tugas Aktif</strong> Anda untuk menyusun sesi belajar otomatis 7 hari ke depan tanpa bentrok.
                    </p>
                    <div class="mb-3">
                        <label for="aiStudyFocusInput" class="rm-form-label">Preferensi Belajar (Opsional)</label>
                        <input type="text" id="aiStudyFocusInput" class="form-control rm-input" placeholder="Contoh: Lebih suka belajar malam jam 19:00-21:00, fokus UAS Basis Data">
                    </div>
                    <div id="aiStudyPlanOutput"></div>
                `;
                const footerHtml = `
                    <button type="button" class="btn-rm-outline" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn-rm-ai" id="runAiStudyPlanBtn"><i class="bi bi-stars"></i> Susun Jadwal dengan AI</button>
                `;
                window.openAiModal('AI Smart Study Planner', formHtml, footerHtml);

                document.getElementById('runAiStudyPlanBtn')?.addEventListener('click', async function () {
                    const out = document.getElementById('aiStudyPlanOutput');
                    const focus = document.getElementById('aiStudyFocusInput')?.value || '';
                    const runBtn = this;
                    runBtn.disabled = true;
                    out.innerHTML = window.aiLoadingHtml('Menyusun rekomendasi jadwal belajar optimal...');

                    try {
                        const res = await fetch('/StudentPlanning/ai/study_plan', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ focus })
                        });
                        const data = await res.json();
                        if (!res.ok || data.error) throw new Error(data.error || 'Gagal menyusun jadwal.');

                        const sessions = data.sessions || [];
                        window.__aiStudySessions = sessions;
                        const rows = sessions.map((s, idx) => `
                            <label class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2" style="background: var(--rm-surface-muted); border: 1px solid var(--rm-border); cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1 ai-study-check" value="${idx}" checked>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 mb-1">
                                        <span class="rm-badge rm-badge-green"><i class="bi bi-calendar3"></i> ${window.aiEscapeHtml(s.date)}</span>
                                        <span class="rm-badge rm-badge-teal"><i class="bi bi-clock"></i> ${window.aiEscapeHtml(s.time)}</span>
                                    </div>
                                    <div class="fw-bold small">${window.aiEscapeHtml(s.activity)}</div>
                                    <div class="small" style="color: var(--rm-text-muted);">${window.aiEscapeHtml(s.notes)}</div>
                                </div>
                            </label>
                        `).join('');

                        out.innerHTML = `
                            <div class="p-3 rounded-3 mb-3 small" style="background: var(--rm-primary-softer); border: 1px solid var(--rm-primary-border);">
                                <strong class="text-primary d-block mb-1"><i class="bi bi-lightbulb-fill me-1"></i>Strategi Belajar AI</strong>
                                ${window.aiEscapeHtml(data.strategy)}
                            </div>
                            ${rows || '<div class="small text-muted">Tidak ada sesi disarankan.</div>'}
                            ${sessions.length ? '<button type="button" class="btn-rm-primary w-100 mt-3" id="applyAiStudyPlanBtn"><i class="bi bi-check2-all"></i> Terapkan Sesi Terpilih ke Jadwal Belajar</button>' : ''}
                        `;

                        document.getElementById('applyAiStudyPlanBtn')?.addEventListener('click', async function () {
                            const selected = Array.from(document.querySelectorAll('.ai-study-check:checked'))
                                .map(cb => window.__aiStudySessions[Number(cb.value)])
                                .filter(Boolean);
                            if (!selected.length) return;
                            this.disabled = true;
                            const saveRes = await fetch('/StudentPlanning/ai/apply_study_plan', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ sessions: selected })
                            });
                            const saveData = await saveRes.json();
                            if (saveData.success) {
                                localStorage.setItem('clickedLinkId', 'belajarLink');
                                window.showToast?.(`${saveData.count} sesi belajar ditambahkan!`, 'success');
                                setTimeout(() => location.reload(), 600);
                            }
                        });
                    } catch (err) {
                        out.innerHTML = `<div class="alert alert-danger small rounded-3 mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${window.aiEscapeHtml(err.message)}</div>`;
                    } finally {
                        runBtn.disabled = false;
                    }
                });
            });

            document.querySelectorAll('.editBelajarBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_belajar/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_belajar').value = data.id_belajar;
                            document.getElementById('dateBelajar').value = data.date;
                            document.getElementById('timeBelajar').value = data.time;
                            document.getElementById('activityBelajar').value = data.activity;
                            document.getElementById('notesBelajar').value = data.notes;
                            document.getElementById('belajarForm').action = '/StudentPlanning/update_belajar';
                            document.getElementById('formTitleBelajar').innerText = 'Edit Jadwal Belajar';
                            document.getElementById('submitButtonBelajar').innerText = 'Update';
                            window.navigateTo('inputBelajarLink');
                        });
                });
            });
        });
    })();
</script>
