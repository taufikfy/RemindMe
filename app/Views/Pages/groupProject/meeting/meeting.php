<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="groupLink">
                <i class="bi bi-arrow-left"></i> Kembali ke Group Project
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-camera-video text-primary"></i> Jadwal Meeting</h2>
        <p class="rm-page-subtitle">Agenda pertemuan kelompok beserta catatan atau notulensi rapat.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-rm-ai" id="aiMeetingNotesBtn">
            <i class="bi bi-stars"></i> AI Notulensi &amp; Action Items
        </button>
        <button type="button" class="btn-rm-primary" id="createMeetingBtn">
            <i class="bi bi-plus-lg"></i> Tambah Meeting
        </button>
    </div>
</div>

<?php if (!empty($meeting)): ?>
    <div class="rm-table-card">
        <div class="table-responsive">
            <table class="rm-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Agenda</th>
                        <th>Catatan / Notulensi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($meeting as $item): ?>
                        <tr>
                            <td><span class="rm-badge rm-badge-green"><i class="bi bi-calendar3"></i> <?= esc($item['date']) ?></span></td>
                            <td class="fw-semibold" style="font-variant-numeric: tabular-nums;"><?= esc($item['time']) ?></td>
                            <td class="fw-semibold"><?= esc($item['activity']) ?></td>
                            <td style="color: var(--rm-text-secondary);"><?= esc($item['notes']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn-rm-icon aiExtractMeetingBtn" data-id="<?= esc($item['id_meeting']) ?>" title="Ekstrak Action Items AI" aria-label="Ekstrak Action Items AI">
                                        <i class="bi bi-stars text-primary"></i>
                                    </button>
                                    <button type="button" class="btn-rm-icon editMeetingBtn" data-id="<?= esc($item['id_meeting']) ?>" title="Edit meeting" aria-label="Edit meeting">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_meeting') ?>" method="post" class="d-inline" data-nav-after-submit="meetingLink" data-confirm="Apakah Anda yakin ingin menghapus jadwal meeting ini?">
                                        <input type="hidden" name="id_meeting" value="<?= esc($item['id_meeting']) ?>">
                                        <button type="submit" class="btn-rm-icon danger" title="Hapus meeting" aria-label="Hapus meeting">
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
        <div class="rm-empty-icon"><i class="bi bi-camera-video"></i></div>
        <div class="rm-empty-title">Belum ada Jadwal Meeting</div>
        <p class="rm-empty-text">Jadwalkan rapat diskusi tim dan simpan catatan pentingnya di sini.</p>
        <button type="button" class="btn-rm-primary" id="createMeetingEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Meeting
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        function resetMeetingForm() {
            document.getElementById('id_meeting').value = '';
            document.getElementById('dateMeeting').value = '';
            document.getElementById('timeMeeting').value = '';
            document.getElementById('activityMeeting').value = '';
            document.getElementById('notesMeeting').value = '';
        }

        function openCreateMeeting() {
            resetMeetingForm();
            document.getElementById('meetingForm').action = '/StudentPlanning/input_meeting';
            document.getElementById('formTitleMeeting').innerText = 'Tambah Jadwal Meeting';
            document.getElementById('submitButtonMeeting').innerText = 'Simpan';
            window.navigateTo('inputMeetingLink');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createMeetingBtn')?.addEventListener('click', openCreateMeeting);
            document.getElementById('createMeetingEmptyBtn')?.addEventListener('click', openCreateMeeting);

            // Feature 5: AI Meeting Notes Summarizer -> To-Do List Group
            async function runMeetingSummary(payload, outputContainer) {
                outputContainer.innerHTML = window.aiLoadingHtml('Merapikan ringkasan rapat & mengekstrak action items tim...');
                try {
                    const res = await fetch('/StudentPlanning/ai/meeting_summary', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (!res.ok || data.error) throw new Error(data.error || 'Gagal menganalisis notulensi.');

                    const items = data.action_items || [];
                    window.__aiMeetingActionItems = items;
                    const rows = items.map((it, idx) => `
                        <label class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2" style="background: var(--rm-surface-muted); border: 1px solid var(--rm-border); cursor: pointer;">
                            <input type="checkbox" class="form-check-input mt-1 ai-group-todo-check" value="${idx}" checked>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="fw-bold small">${window.aiEscapeHtml(it.catatan)}</span>
                                    ${it.priority ? '<span class="rm-badge rm-badge-amber"><i class="bi bi-star-fill"></i> Priority</span>' : ''}
                                </div>
                                <div class="small" style="color: var(--rm-text-muted);">${window.aiEscapeHtml(it.keterangan)}</div>
                            </div>
                        </label>
                    `).join('');

                    outputContainer.innerHTML = `
                        <div class="p-3 rounded-3 mb-3 small" style="background: var(--rm-primary-softer); border: 1px solid var(--rm-primary-border); white-space: pre-wrap;">
                            <strong class="text-primary d-block mb-1"><i class="bi bi-file-text-fill me-1"></i>Ringkasan Rapat</strong>${window.aiEscapeHtml(data.summary)}
                        </div>
                        <div class="fw-bold small mb-2">Action Items → To-Do List Group:</div>
                        ${rows || '<div class="small text-muted">Tidak ada action item terdeteksi.</div>'}
                        ${items.length ? '<button type="button" class="btn-rm-primary w-100 mt-3" id="applyAiGroupTodosBtn"><i class="bi bi-list-check"></i> Simpan ke To-Do List Group</button>' : ''}
                    `;

                    document.getElementById('applyAiGroupTodosBtn')?.addEventListener('click', async function () {
                        const selected = Array.from(document.querySelectorAll('.ai-group-todo-check:checked'))
                            .map(cb => window.__aiMeetingActionItems[Number(cb.value)])
                            .filter(Boolean);
                        if (!selected.length) return;
                        this.disabled = true;
                        const saveRes = await fetch('/StudentPlanning/ai/apply_group_todos', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action_items: selected })
                        });
                        const saveData = await saveRes.json();
                        if (saveData.success) {
                            localStorage.setItem('clickedLinkId', 'todoListLink');
                            window.showToast?.(`${saveData.count} action item ditambahkan ke To-Do List Group!`, 'success');
                            setTimeout(() => location.reload(), 600);
                        }
                    });
                } catch (err) {
                    outputContainer.innerHTML = `<div class="alert alert-danger small rounded-3 mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${window.aiEscapeHtml(err.message)}</div>`;
                }
            }

            document.getElementById('aiMeetingNotesBtn')?.addEventListener('click', function () {
                const bodyHtml = `
                    <div class="mb-3">
                        <label for="aiRawMeetingNotes" class="rm-form-label">Tempel Notulensi / Catatan Rapat Mentah</label>
                        <textarea id="aiRawMeetingNotes" class="form-control rm-input" rows="5" placeholder="Contoh: Rapat sprint 2: Budi kerjakan halaman login sebelum Kamis, Rani desain database ERD prioritas tinggi, demo ke dosen hari Senin..."></textarea>
                    </div>
                    <div id="aiMeetingOutput"></div>
                `;
                const footerHtml = `
                    <button type="button" class="btn-rm-outline" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn-rm-ai" id="runAiMeetingBtn"><i class="bi bi-stars"></i> Ringkas &amp; Ekstrak Action Items</button>
                `;
                window.openAiModal('AI Notulensi Meeting', bodyHtml, footerHtml);

                document.getElementById('runAiMeetingBtn')?.addEventListener('click', function () {
                    const rawNotes = document.getElementById('aiRawMeetingNotes')?.value || '';
                    runMeetingSummary({ notes: rawNotes }, document.getElementById('aiMeetingOutput'));
                });
            });

            document.querySelectorAll('.aiExtractMeetingBtn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const idMeeting = Number(this.dataset.id);
                    window.openAiModal('AI Notulensi Meeting', '<div id="aiMeetingOutput"></div>');
                    runMeetingSummary({ id_meeting: idMeeting }, document.getElementById('aiMeetingOutput'));
                });
            });

            document.querySelectorAll('.editMeetingBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_meeting/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_meeting').value = data.id_meeting;
                            document.getElementById('dateMeeting').value = data.date;
                            document.getElementById('timeMeeting').value = data.time;
                            document.getElementById('activityMeeting').value = data.activity;
                            document.getElementById('notesMeeting').value = data.notes;
                            document.getElementById('meetingForm').action = '/StudentPlanning/update_meeting';
                            document.getElementById('formTitleMeeting').innerText = 'Edit Jadwal Meeting';
                            document.getElementById('submitButtonMeeting').innerText = 'Update';
                            window.navigateTo('inputMeetingLink');
                        });
                });
            });
        });
    })();
</script>
