<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="groupLink">
                <i class="bi bi-arrow-left"></i> Kembali ke Group Project
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-kanban text-primary"></i> Daftar Project</h2>
        <p class="rm-page-subtitle">Pantau status pengerjaan dan tenggat waktu setiap proyek kelompok.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createProjectBtn">
        <i class="bi bi-plus-lg"></i> Tambah Project
    </button>
</div>

<?php if (!empty($projects)): ?>
    <div class="rm-filter-bar">
        <div class="rm-filter-pills" id="projectStatusFilters">
            <button type="button" class="rm-filter-pill active" data-status="all">Semua</button>
            <button type="button" class="rm-filter-pill" data-status="not_started">Not Started</button>
            <button type="button" class="rm-filter-pill" data-status="in_progress">In Progress</button>
            <button type="button" class="rm-filter-pill" data-status="done">Done</button>
        </div>
        <div class="rm-search-wrap">
            <i class="bi bi-search"></i>
            <input type="search" id="projectSearchInput" class="form-control rm-input" placeholder="Cari nama project...">
        </div>
    </div>

    <div class="rm-table-card">
        <div class="table-responsive">
            <table class="rm-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Nama Project</th>
                        <th>Deadline</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <?php
                            $st = $project['status'] ?? 'not_started';
                            $badgeClass = 'rm-badge-gray';
                            $badgeLabel = 'Not Started';
                            $badgeIcon = 'bi-circle';
                            if ($st === 'in_progress') {
                                $badgeClass = 'rm-badge-amber';
                                $badgeLabel = 'In Progress';
                                $badgeIcon = 'bi-hourglass-split';
                            } elseif ($st === 'done') {
                                $badgeClass = 'rm-badge-green';
                                $badgeLabel = 'Done';
                                $badgeIcon = 'bi-check-circle-fill';
                            } else {
                                $badgeLabel = ucwords(str_replace('_', ' ', $st));
                            }
                        ?>
                        <tr class="project-filter-row" data-status="<?= esc($st) ?>" data-search="<?= esc(strtolower($project['project'] ?? '')) ?>">
                            <td>
                                <span class="rm-badge <?= $badgeClass ?>">
                                    <i class="bi <?= $badgeIcon ?>"></i> <?= esc($badgeLabel) ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= esc($project['project']) ?></td>
                            <td>
                                <span class="rm-badge rm-badge-teal">
                                    <i class="bi bi-calendar-event"></i> <?= esc($project['deadline']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn-rm-icon editProjectBtn" data-id="<?= esc($project['id_project']) ?>" title="Edit project" aria-label="Edit project">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_project') ?>" method="post" class="d-inline" data-nav-after-submit="projectLink" data-confirm="Apakah Anda yakin ingin menghapus project ini?">
                                        <input type="hidden" name="id_project" value="<?= esc($project['id_project']) ?>">
                                        <button type="submit" class="btn-rm-icon danger" title="Hapus project" aria-label="Hapus project">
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
        <div class="rm-empty-icon" style="background: var(--rm-info-soft); color: var(--rm-info);"><i class="bi bi-kanban"></i></div>
        <div class="rm-empty-title">Belum ada Group Project</div>
        <p class="rm-empty-text">Tambahkan proyek kelompok pertama Anda untuk mulai melacak status dan deadline.</p>
        <button type="button" class="btn-rm-primary" id="createProjectEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah Project
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        let activeStatus = 'all';

        function applyProjectFilter() {
            const q = (document.getElementById('projectSearchInput')?.value || '').trim().toLowerCase();
            document.querySelectorAll('.project-filter-row').forEach(row => {
                const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
                const matchQ = q === '' || (row.dataset.search || '').includes(q);
                row.classList.toggle('d-none', !(matchStatus && matchQ));
            });
        }

        function resetProjectForm() {
            document.getElementById('id_project').value = '';
            document.getElementById('projectProject').value = '';
            document.getElementById('statusProject').value = 'not_started';
            document.getElementById('deadlineProject').value = '';
        }

        function openCreateProject() {
            resetProjectForm();
            document.getElementById('projectForm').action = '/StudentPlanning/input_project';
            document.getElementById('formTitleProject').innerText = 'Tambah Project';
            document.getElementById('submitButtonProject').innerText = 'Simpan Project';
            window.navigateTo('inputProjectLink');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createProjectBtn')?.addEventListener('click', openCreateProject);
            document.getElementById('createProjectEmptyBtn')?.addEventListener('click', openCreateProject);

            document.querySelectorAll('#projectStatusFilters .rm-filter-pill').forEach(pill => {
                pill.addEventListener('click', function () {
                    document.querySelectorAll('#projectStatusFilters .rm-filter-pill').forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeStatus = this.dataset.status || 'all';
                    applyProjectFilter();
                });
            });
            document.getElementById('projectSearchInput')?.addEventListener('input', applyProjectFilter);

            document.querySelectorAll('.editProjectBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_project/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_project').value = data.id_project;
                            document.getElementById('projectProject').value = data.project;
                            document.getElementById('statusProject').value = data.status || 'not_started';
                            document.getElementById('deadlineProject').value = data.deadline;
                            document.getElementById('projectForm').action = '/StudentPlanning/update_project';
                            document.getElementById('formTitleProject').innerText = 'Edit Project';
                            document.getElementById('submitButtonProject').innerText = 'Update Project';
                            window.navigateTo('inputProjectLink');
                        });
                });
            });
        });
    })();
</script>
