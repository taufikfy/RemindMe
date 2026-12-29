<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-list-task text-primary"></i> Daftar Tugas</h2>
        <p class="rm-page-subtitle">Pantau seluruh tugas kuliah, tenggat waktu, dan berkas lampiran Anda.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createTugasBtn">
        <i class="bi bi-plus-lg"></i> Tambah Tugas
    </button>
</div>

<?php if (!empty($tugass)): ?>
    <div class="rm-filter-bar">
        <div class="rm-search-wrap">
            <i class="bi bi-search"></i>
            <input type="search" id="tugasSearchInput" class="form-control rm-input" placeholder="Cari tugas atau mata kuliah...">
        </div>
    </div>

    <div class="row g-3" id="tugasCardsGrid">
        <?php foreach ($tugass as $item): ?>
            <?php
                $matkulLabel = $matkulMap[(int) ($item['id_matkul'] ?? 0)] ?? '';
                $searchHaystack = strtolower(($item['namatugas'] ?? '') . ' ' . ($item['deskripsi'] ?? '') . ' ' . $matkulLabel);
            ?>
            <div class="col-12 col-lg-6 tugas-filter-item" data-search="<?= esc($searchHaystack) ?>">
                <div class="rm-card rm-card-hover h-100">
                    <div class="rm-card-body d-flex flex-column justify-content-between h-100">
                        <div>
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <div>
                                    <?php if ($matkulLabel !== ''): ?>
                                        <span class="rm-badge rm-badge-green mb-1" style="font-size: 0.72rem;"><i class="bi bi-book"></i> <?= esc($matkulLabel) ?></span>
                                    <?php endif; ?>
                                    <h5 class="fw-bold mb-0" style="color: var(--rm-text);"><?= esc($item['namatugas']) ?></h5>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <button type="button" class="btn-rm-ai py-1 px-2 aiBreakdownTugasBtn" style="font-size: 0.76rem;" data-id="<?= esc($item['id_tugas']) ?>" title="Pecah tugas jadi To-Do List dengan AI">
                                        <i class="bi bi-stars"></i> Pecah AI
                                    </button>
                                    <button type="button" class="btn-rm-icon editTugasBtn" data-id="<?= esc($item['id_tugas']) ?>" title="Edit tugas" aria-label="Edit tugas">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_tugas') ?>" method="post" class="d-inline" data-nav-after-submit="tugasLink" data-confirm="Apakah Anda yakin ingin menghapus tugas ini?">
                                        <input type="hidden" name="id_tugas" value="<?= esc($item['id_tugas']) ?>">
                                        <button type="submit" class="btn-rm-icon danger" title="Hapus tugas" aria-label="Hapus tugas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <p class="mb-3" style="color: var(--rm-text-secondary); font-size: 0.91rem; line-height: 1.6;">
                                <?= esc($item['deskripsi']) ?>
                            </p>
                        </div>

                        <div class="pt-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-top: 1px solid var(--rm-border);">
                            <div class="d-flex flex-wrap gap-2">
                                <span class="rm-badge rm-badge-amber"><i class="bi bi-calendar-event"></i> <?= esc($item['deadline']) ?></span>
                                <span class="rm-badge rm-badge-teal"><i class="bi bi-clock"></i> <?= esc($item['jam']) ?></span>
                            </div>

                            <?php if (!empty($item['file'])): ?>
                                <a href="<?= base_url('assets/tugas/' . rawurlencode($item['file'])) ?>" download class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;">
                                    <i class="bi bi-paperclip"></i>
                                    <span class="text-truncate" style="max-width: 160px;"><?= esc($item['file']) ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="rm-empty-state">
        <div class="rm-empty-icon" style="background: var(--rm-warning-soft); color: var(--rm-warning);"><i class="bi bi-list-task"></i></div>
        <div class="rm-empty-title">Belum ada Tugas</div>
        <p class="rm-empty-text">Tambahkan tugas kuliah Anda beserta tenggat waktu dan file panduan agar tidak terlupa.</p>
        <button type="button" class="btn-rm-primary" id="createTugasEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Tugas
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        function resetTugasForm() {
            document.getElementById('id_tugas').value = '';
            document.getElementById('namatugas').value = '';
            document.getElementById('deskripsiTugas').value = '';
            document.getElementById('deadlineTugas').value = '';
            document.getElementById('jamTugas').value = '';
            const matkulSelect = document.getElementById('tugasIdMatkul');
            if (matkulSelect && matkulSelect.options.length > 0) matkulSelect.selectedIndex = 0;
            const fileInput = document.getElementById('fileTugas');
            if (fileInput) fileInput.value = '';
        }

        function openCreateTugas() {
            resetTugasForm();
            document.getElementById('tugasForm').action = '/StudentPlanning/input_tugas';
            document.getElementById('formTitleTugas').innerText = 'Tambah Tugas';
            document.getElementById('submitButtonTugas').innerText = 'Simpan Tugas';
            window.navigateTo('createTugas');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createTugasBtn')?.addEventListener('click', openCreateTugas);
            document.getElementById('createTugasEmptyBtn')?.addEventListener('click', openCreateTugas);

            document.getElementById('tugasSearchInput')?.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                document.querySelectorAll('.tugas-filter-item').forEach(el => {
                    el.classList.toggle('d-none', q !== '' && !(el.dataset.search || '').includes(q));
                });
            });

            // Feature 3: AI Task Breakdown & Auto-Priority
            document.querySelectorAll('.aiBreakdownTugasBtn').forEach(btn => {
                btn.addEventListener('click', async function () {
                    const idTugas = Number(this.dataset.id);
                    window.openAiModal('AI Task Breakdown', window.aiLoadingHtml('Memecah tugas menjadi langkah To-Do List & menentukan prioritas...'));
                    try {
                        const res = await fetch('/StudentPlanning/ai/breakdown_tugas', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id_tugas: idTugas })
                        });
                        const data = await res.json();
                        if (!res.ok || data.error) throw new Error(data.error || 'Gagal memecah tugas.');

                        const todos = data.todos || [];
                        window.__aiBreakdownTodos = todos;
                        const rows = todos.map((t, idx) => `
                            <label class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2" style="background: var(--rm-surface-muted); border: 1px solid var(--rm-border); cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-1 ai-todo-check" value="${idx}" checked>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="fw-bold small">${window.aiEscapeHtml(t.catatan)}</span>
                                        ${t.priority ? '<span class="rm-badge rm-badge-amber"><i class="bi bi-star-fill"></i> Priority</span>' : ''}
                                    </div>
                                    <div class="small" style="color: var(--rm-text-muted);">${window.aiEscapeHtml(t.keterangan)}</div>
                                </div>
                            </label>
                        `).join('');

                        const bodyHtml = `
                            <div class="p-3 rounded-3 mb-3 small" style="background: var(--rm-primary-softer); border: 1px solid var(--rm-primary-border);">
                                <strong class="text-primary d-block mb-1"><i class="bi bi-lightbulb-fill me-1"></i>Tips untuk "${window.aiEscapeHtml(data.tugas)}"</strong>
                                ${window.aiEscapeHtml(data.tips)}
                            </div>
                            ${rows}
                        `;
                        const footerHtml = `
                            <button type="button" class="btn-rm-outline" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-rm-primary" id="applyAiTodosBtn"><i class="bi bi-check2-square"></i> Simpan ke To-Do List</button>
                        `;
                        window.openAiModal('AI Task Breakdown', bodyHtml, footerHtml);

                        document.getElementById('applyAiTodosBtn')?.addEventListener('click', async function () {
                            const selected = Array.from(document.querySelectorAll('.ai-todo-check:checked'))
                                .map(cb => window.__aiBreakdownTodos[Number(cb.value)])
                                .filter(Boolean);
                            if (!selected.length) return;
                            this.disabled = true;
                            const saveRes = await fetch('/StudentPlanning/ai/apply_todos', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ todos: selected })
                            });
                            const saveData = await saveRes.json();
                            if (saveData.success) {
                                localStorage.setItem('clickedLinkId', 'todoListMMLink');
                                window.showToast?.(`${saveData.count} sub-task ditambahkan ke To-Do List!`, 'success');
                                setTimeout(() => location.reload(), 600);
                            }
                        });
                    } catch (err) {
                        window.openAiModal('AI Task Breakdown', `<div class="alert alert-danger small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${window.aiEscapeHtml(err.message)}</div>`);
                    }
                });
            });

            document.querySelectorAll('.editTugasBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_tugas/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_tugas').value = data.id_tugas;
                            document.getElementById('namatugas').value = data.namatugas;
                            document.getElementById('deskripsiTugas').value = data.deskripsi;
                            document.getElementById('deadlineTugas').value = data.deadline;
                            document.getElementById('jamTugas').value = data.jam;
                            const matkulSelect = document.getElementById('tugasIdMatkul');
                            if (matkulSelect && data.id_matkul) matkulSelect.value = String(data.id_matkul);
                            document.getElementById('tugasForm').action = '/StudentPlanning/update_tugas';
                            document.getElementById('formTitleTugas').innerText = 'Edit Tugas';
                            document.getElementById('submitButtonTugas').innerText = 'Update Tugas';
                            window.navigateTo('createTugas');
                        });
                });
            });
        });
    })();
</script>
