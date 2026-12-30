<?php
    $userNama = $user['nama'] ?? 'Mahasiswa';
    $totalMatkul = isset($matkuls) ? count($matkuls) : 0;
    $totalJadwal = isset($jadwalmatkuls) ? count($jadwalmatkuls) : 0;
    $totalTugas = isset($tugass) ? count($tugass) : 0;
    $totalProject = isset($projects) ? count($projects) : 0;
?>

<!-- Welcome Hero Banner -->
<div class="rm-hero">
    <div class="position-relative" style="z-index: 1;">
        <span class="badge rounded-pill mb-2 px-3 py-1" style="background: rgba(255,255,255,0.18); font-weight: 600;">
            <i class="bi bi-sun me-1"></i> Dashboard Akademik
        </span>
        <h2 class="rm-hero-title">Halo, <?= esc($userNama) ?>!</h2>
        <p class="rm-hero-sub">Pantau daftar prioritas, jadwal kuliah, dan progres proyek Anda hari ini.</p>
    </div>
</div>

<!-- AI Natural Language Quick-Add -->
<div class="rm-ai-quickbar">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="rm-badge rm-badge-green"><i class="bi bi-stars"></i> Gemini AI Quick-Add</span>
            <span class="small fw-semibold" style="color: var(--rm-text-secondary);">Tambah tugas, meeting, belajar, to-do, atau catatan kalender dari 1 kalimat</span>
        </div>
    </div>
    <form id="aiQuickAddForm" class="d-flex flex-column flex-sm-row gap-2">
        <input type="text" id="aiQuickAddInput" class="form-control rm-input flex-grow-1" placeholder="Contoh: Besok jam 19:00 meeting kelompok bahas UI, sama tugas Basis Data deadline Jumat 23:59" required>
        <button type="submit" id="aiQuickAddBtn" class="btn-rm-ai flex-shrink-0 px-4">
            <i class="bi bi-stars"></i>
            <span>Proses AI</span>
        </button>
    </form>
    <div class="d-flex flex-wrap gap-2 mt-2">
        <button type="button" class="rm-ai-chip" data-prompt="Besok jam 19:00 meeting kelompok bahas UI dan buat to-do prioritas siapkan slide presentasi">+ Meeting &amp; To-Do</button>
        <button type="button" class="rm-ai-chip" data-prompt="Tugas Pemrograman Web deadline 3 hari lagi jam 23:59 buat laporan modul 4">+ Tugas Deadline</button>
        <button type="button" class="rm-ai-chip" data-prompt="Jadwal belajar besok malam jam 20:00 review materi algoritma bab 5">+ Jadwal Belajar</button>
    </div>
    <div id="aiQuickAddResult" class="mt-3 d-none"></div>
</div>

<!-- Quick Stats KPIs -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="rm-stat-card" data-nav="mataKuliahLink">
            <div class="rm-stat-icon green"><i class="bi bi-book"></i></div>
            <div>
                <div class="rm-stat-value"><?= $totalMatkul ?></div>
                <div class="rm-stat-label">Mata Kuliah</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="rm-stat-card" data-nav="jadwalKuliahLink">
            <div class="rm-stat-icon teal"><i class="bi bi-clock-history"></i></div>
            <div>
                <div class="rm-stat-value"><?= $totalJadwal ?></div>
                <div class="rm-stat-label">Jadwal Kuliah</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="rm-stat-card" data-nav="tugasLink">
            <div class="rm-stat-icon amber"><i class="bi bi-list-task"></i></div>
            <div>
                <div class="rm-stat-value"><?= $totalTugas ?></div>
                <div class="rm-stat-label">Tugas Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="rm-stat-card" data-nav="projectLink">
            <div class="rm-stat-icon blue"><i class="bi bi-kanban"></i></div>
            <div>
                <div class="rm-stat-value"><?= $totalProject ?></div>
                <div class="rm-stat-label">Group Project</div>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Deadlines Widget -->
<section class="mb-4">
    <div class="rm-page-header mb-3">
        <div>
            <h3 class="rm-page-heading" style="font-size: 1.2rem;">
                <i class="bi bi-alarm-fill text-primary"></i> Upcoming Deadlines
            </h3>
            <p class="rm-page-subtitle">Agenda tugas, timeline, project, dan meeting terdekat Anda.</p>
        </div>
        <button type="button" class="btn-rm-outline" data-nav="timeLineLink">
            <span>Lihat Timeline</span>
            <i class="bi bi-arrow-right"></i>
        </button>
    </div>

    <?php if (!empty($upcomingDeadlines)): ?>
        <div class="row g-2">
            <?php foreach ($upcomingDeadlines as $dl): ?>
                <?php
                    $diff = (int) $dl['diffDays'];
                    if ($diff < 0) {
                        $statusBadge = '<span class="rm-badge rm-badge-danger"><i class="bi bi-exclamation-circle-fill"></i> Terlewat ' . abs($diff) . 'h</span>';
                    } elseif ($diff === 0) {
                        $statusBadge = '<span class="rm-badge rm-badge-amber"><i class="bi bi-lightning-fill"></i> Hari Ini</span>';
                    } elseif ($diff <= 3) {
                        $statusBadge = '<span class="rm-badge rm-badge-amber"><i class="bi bi-hourglass-split"></i> H-' . $diff . '</span>';
                    } else {
                        $statusBadge = '<span class="rm-badge rm-badge-green"><i class="bi bi-calendar-event"></i> H-' . $diff . '</span>';
                    }
                ?>
                <div class="col-12 col-lg-6">
                    <div class="rm-deadline-item" data-nav="<?= esc($dl['nav']) ?>">
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="rm-badge rm-badge-teal" style="font-size: 0.7rem;"><?= esc($dl['type']) ?></span>
                                <span class="small fw-semibold" style="color: var(--rm-text-muted);">
                                    <?= esc($dl['date']) ?><?= !empty($dl['time']) ? ' • ' . esc($dl['time']) : '' ?>
                                </span>
                            </div>
                            <div class="fw-bold text-truncate" style="color: var(--rm-text);"><?= esc($dl['title']) ?></div>
                            <div class="small text-truncate" style="color: var(--rm-text-muted);"><?= esc($dl['subtitle']) ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <?= $statusBadge ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="rm-empty-state py-4">
            <div class="rm-empty-icon"><i class="bi bi-calendar2-check"></i></div>
            <div class="rm-empty-title">Belum ada deadline terdekat</div>
            <p class="rm-empty-text">Tambahkan Tugas, Timeline Tugas, Project, atau Meeting untuk memantau jadwal terdekat di sini.</p>
        </div>
    <?php endif; ?>
</section>

<!-- Unified 2-Column Interactive Priority Checklist Panels -->
<section>
    <div class="row g-4">
        <!-- Personal Priority Panel -->
        <div class="col-12 col-lg-6">
            <div class="rm-prio-panel">
                <div class="rm-prio-panel-head">
                    <div class="rm-prio-panel-title">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span>Priority List</span>
                        <span class="rm-badge rm-badge-green" id="homeUserPrioCount"><?= count($todolistuserPriority) ?></span>
                    </div>
                    <button type="button" class="rm-prio-manage-link" data-nav="todoListMMLink">
                        <span>Kelola</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>

                <div class="rm-prio-list" id="homeUserPriorityContainer">
                    <?php if (!empty($todolistuserPriority)): ?>
                        <?php foreach ($todolistuserPriority as $item): ?>
                            <?php $isDone = !empty($item['selesai']); ?>
                            <div class="rm-prio-row <?= $isDone ? 'is-done' : '' ?>" id="homePrioUserRow_<?= esc($item['id_todolistuser']) ?>">
                                <input type="checkbox" class="form-check-input rm-prio-check" <?= $isDone ? 'checked' : '' ?> onchange="toggleHomeTodoDone('user', <?= (int) $item['id_todolistuser'] ?>, this)" aria-label="Tandai selesai">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="rm-prio-row-title"><?= esc($item['catatan']) ?></div>
                                    <p class="rm-prio-row-desc"><?= esc($item['keterangan']) ?></p>
                                </div>
                                <?php if ($isDone): ?>
                                    <span class="rm-badge rm-badge-gray flex-shrink-0">Selesai</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 px-3" style="color: var(--rm-text-muted);">
                            <i class="bi bi-check2-square fs-3 d-block mb-2 text-primary opacity-75"></i>
                            <div class="fw-semibold small" style="color: var(--rm-text);">Belum ada prioritas pribadi</div>
                            <div class="small mt-1">Tandai item <strong>Priority</strong> di To-Do List agar langsung muncul di sini.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Group Priority Panel -->
        <div class="col-12 col-lg-6">
            <div class="rm-prio-panel">
                <div class="rm-prio-panel-head">
                    <div class="rm-prio-panel-title">
                        <i class="bi bi-people-fill text-third"></i>
                        <span>Group Priority List</span>
                        <span class="rm-badge rm-badge-teal" id="homeGroupPrioCount"><?= count($todolistgroupPriority) ?></span>
                    </div>
                    <button type="button" class="rm-prio-manage-link teal" data-nav="todoListLink">
                        <span>Kelola</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>

                <div class="rm-prio-list" id="homeGroupPriorityContainer">
                    <?php if (!empty($todolistgroupPriority)): ?>
                        <?php foreach ($todolistgroupPriority as $item): ?>
                            <?php $isDone = !empty($item['selesai']); ?>
                            <div class="rm-prio-row <?= $isDone ? 'is-done' : '' ?>" id="homePrioGroupRow_<?= esc($item['id_todolistgroup']) ?>">
                                <input type="checkbox" class="form-check-input rm-prio-check" <?= $isDone ? 'checked' : '' ?> onchange="toggleHomeTodoDone('group', <?= (int) $item['id_todolistgroup'] ?>, this)" aria-label="Tandai selesai">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="rm-prio-row-title"><?= esc($item['catatan']) ?></div>
                                    <p class="rm-prio-row-desc"><?= esc($item['keterangan']) ?></p>
                                </div>
                                <?php if ($isDone): ?>
                                    <span class="rm-badge rm-badge-gray flex-shrink-0">Selesai</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 px-3" style="color: var(--rm-text-muted);">
                            <i class="bi bi-people fs-3 d-block mb-2 text-third opacity-75"></i>
                            <div class="fw-semibold small" style="color: var(--rm-text);">Belum ada prioritas tim</div>
                            <div class="small mt-1">Tandai item <strong>Priority</strong> di To-Do List Group agar agenda tim mudah dipantau.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.toggleHomeTodoDone = function (scope, id, checkbox) {
        const isGroup = scope === 'group';
        const row = document.getElementById(isGroup ? `homePrioGroupRow_${id}` : `homePrioUserRow_${id}`);
        if (row) row.classList.toggle('is-done', checkbox.checked);

        // Sync matching switch inside the To-Do List page
        const targetSwitch = document.getElementById(isGroup ? `selesai_${id}` : `selesaiUser_${id}`);
        if (targetSwitch) {
            targetSwitch.checked = checkbox.checked;
            const todoCard = document.getElementById(isGroup ? `todoGroupCard_${id}` : `todoUserCard_${id}`);
            if (todoCard) todoCard.classList.toggle('is-done', checkbox.checked);
        }

        const url = isGroup
            ? `<?= base_url('StudentPlanning/update_selesaigroup') ?>/${id}`
            : `<?= base_url('StudentPlanning/update_selesaiuser') ?>/${id}`;
        const body = isGroup ? { selesai: checkbox.checked } : { selesaiUser: checkbox.checked };

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        }).then(() => {
            window.showToast?.(checkbox.checked ? 'Ditandai selesai.' : 'Status selesai dibatalkan.', 'success');
            if (typeof window.syncHomePriorityLists === 'function') window.syncHomePriorityLists();
        });
    };

    window.syncHomePriorityLists = function () {
        function escHtml(s) {
            return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function renderPanel(containerId, countId, selector, isGroup) {
            const container = document.getElementById(containerId);
            const countEl = document.getElementById(countId);
            if (!container) return;

            const cards = Array.from(document.querySelectorAll(selector)).filter(card => {
                const prioInput = card.querySelector('input[id^="priority"]');
                return prioInput && prioInput.checked;
            });

            if (countEl) countEl.textContent = String(cards.length);

            if (cards.length === 0) {
                container.innerHTML = isGroup
                    ? `<div class="text-center py-5 px-3" style="color: var(--rm-text-muted);">
                            <i class="bi bi-people fs-3 d-block mb-2 text-third opacity-75"></i>
                            <div class="fw-semibold small" style="color: var(--rm-text);">Belum ada prioritas tim</div>
                            <div class="small mt-1">Tandai item <strong>Priority</strong> di To-Do List Group agar agenda tim mudah dipantau.</div>
                       </div>`
                    : `<div class="text-center py-5 px-3" style="color: var(--rm-text-muted);">
                            <i class="bi bi-check2-square fs-3 d-block mb-2 text-primary opacity-75"></i>
                            <div class="fw-semibold small" style="color: var(--rm-text);">Belum ada prioritas pribadi</div>
                            <div class="small mt-1">Tandai item <strong>Priority</strong> di To-Do List agar langsung muncul di sini.</div>
                       </div>`;
                return;
            }

            const scope = isGroup ? 'group' : 'user';
            container.innerHTML = cards.map(card => {
                const rawId = (card.id || '').split('_')[1] || '';
                const catatan = escHtml(card.dataset.catatan || '');
                const keterangan = escHtml(card.dataset.keterangan || '');
                const doneInput = card.querySelector('input[id^="selesai"]');
                const isDone = doneInput && doneInput.checked;
                const rowId = isGroup ? `homePrioGroupRow_${rawId}` : `homePrioUserRow_${rawId}`;

                return `<div class="rm-prio-row ${isDone ? 'is-done' : ''}" id="${rowId}">
                    <input type="checkbox" class="form-check-input rm-prio-check" ${isDone ? 'checked' : ''} onchange="toggleHomeTodoDone('${scope}', ${Number(rawId)}, this)" aria-label="Tandai selesai">
                    <div class="min-w-0 flex-grow-1">
                        <div class="rm-prio-row-title">${catatan}</div>
                        <p class="rm-prio-row-desc">${keterangan}</p>
                    </div>
                    ${isDone ? '<span class="rm-badge rm-badge-gray flex-shrink-0">Selesai</span>' : ''}
                </div>`;
            }).join('');
        }

        renderPanel('homeUserPriorityContainer', 'homeUserPrioCount', '.rm-todo-user-card', false);
        renderPanel('homeGroupPriorityContainer', 'homeGroupPrioCount', '.rm-todo-group-card', true);
    };

    // AI Quick-Add Handler
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('aiQuickAddInput');
        const btn = document.getElementById('aiQuickAddBtn');
        const resultBox = document.getElementById('aiQuickAddResult');

        document.querySelectorAll('.rm-ai-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                if (input) {
                    input.value = this.dataset.prompt || '';
                    input.focus();
                }
            });
        });

        document.getElementById('aiQuickAddForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();
            const prompt = (input?.value || '').trim();
            if (!prompt) return;

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span><span>Memproses...</span>';
            resultBox.classList.add('d-none');

            try {
                const res = await fetch('/StudentPlanning/ai/quick_add', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ prompt })
                });
                const data = await res.json();

                if (!res.ok || data.error) {
                    throw new Error(data.error || 'Gagal memproses perintah AI.');
                }

                const itemsHtml = (data.saved || []).map(it =>
                    `<li class="mb-1"><span class="rm-badge rm-badge-teal me-1">${window.aiEscapeHtml(it.kind)}</span> ${window.aiEscapeHtml(it.label)}</li>`
                ).join('');

                resultBox.innerHTML = `
                    <div class="p-3 rounded-3" style="background: var(--rm-primary-softer); border: 1px solid var(--rm-primary-border);">
                        <div class="fw-bold small mb-1 text-primary"><i class="bi bi-check-circle-fill me-1"></i>${window.aiEscapeHtml(data.reply)}</div>
                        ${itemsHtml ? `<ul class="list-unstyled small mb-2">${itemsHtml}</ul>` : ''}
                        <button type="button" class="btn-rm-outline py-1 px-3" style="font-size: 0.78rem;" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise"></i> Muat Ulang Dashboard
                        </button>
                    </div>
                `;
                resultBox.classList.remove('d-none');
                input.value = '';
                window.showToast?.('Agenda berhasil ditambahkan oleh AI!', 'success');
            } catch (err) {
                resultBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small mb-0 rounded-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>${window.aiEscapeHtml(err.message)}</div>`;
                resultBox.classList.remove('d-none');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-stars"></i><span>Proses AI</span>';
            }
        });
    });
</script>
