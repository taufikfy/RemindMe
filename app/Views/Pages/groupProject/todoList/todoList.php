<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="groupLink">
                <i class="bi bi-arrow-left"></i> Kembali ke Group Project
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-list-check text-primary"></i> To-Do List Group</h2>
        <p class="rm-page-subtitle">Daftar tugas bersama untuk proyek tim Anda.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createTodoGroupBtn">
        <i class="bi bi-plus-lg"></i> Tambah To-Do Group
    </button>
</div>

<?php if (!empty($todolistgroup)): ?>
    <div class="row g-3">
        <?php foreach ($todolistgroup as $item): ?>
            <?php
                $isPriority = !empty($item['priority']);
                $isDone = !empty($item['selesai']);
            ?>
            <div class="col-12 col-md-6">
                <div class="rm-todo-card rm-todo-group-card <?= $isPriority ? 'is-priority' : '' ?> <?= $isDone ? 'is-done' : '' ?>" id="todoGroupCard_<?= esc($item['id_todolistgroup']) ?>" data-catatan="<?= esc($item['catatan']) ?>" data-keterangan="<?= esc($item['keterangan']) ?>">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div class="min-w-0">
                            <h5 class="rm-todo-title mb-1"><?= esc($item['catatan']) ?></h5>
                            <p class="rm-todo-desc"><?= esc($item['keterangan']) ?></p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button" class="btn-rm-icon editTodolistgrupBtn" data-id="<?= esc($item['id_todolistgroup']) ?>" title="Edit" aria-label="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('StudentPlanning/delete_todolistgroup') ?>" method="post" class="d-inline" data-nav-after-submit="todoListLink" data-confirm="Apakah Anda yakin ingin menghapus To-Do List Group ini?">
                                <input type="hidden" name="id_todolistgroup" value="<?= esc($item['id_todolistgroup']) ?>">
                                <button type="submit" class="btn-rm-icon danger" title="Hapus" aria-label="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3" style="border-top: 1px solid var(--rm-border);">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="priority_<?= esc($item['id_todolistgroup']) ?>" <?= $isPriority ? 'checked' : '' ?> onchange="updatePriority(<?= (int) $item['id_todolistgroup'] ?>, this)">
                            <label class="form-check-label small fw-semibold" style="color: var(--rm-text-secondary);" for="priority_<?= esc($item['id_todolistgroup']) ?>">
                                <i class="bi bi-star-fill text-warning me-1"></i>Priority
                            </label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="selesai_<?= esc($item['id_todolistgroup']) ?>" <?= $isDone ? 'checked' : '' ?> onchange="updateSelesai(<?= (int) $item['id_todolistgroup'] ?>, this)">
                            <label class="form-check-label small fw-semibold" style="color: var(--rm-text-secondary);" for="selesai_<?= esc($item['id_todolistgroup']) ?>">
                                <i class="bi bi-check-circle-fill text-success me-1"></i>Selesai
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="rm-empty-state">
        <div class="rm-empty-icon" style="background: var(--rm-secondary-soft); color: var(--rm-secondary);"><i class="bi bi-list-check"></i></div>
        <div class="rm-empty-title">Belum ada To-Do List Group</div>
        <p class="rm-empty-text">Buat daftar tugas tim agar pembagian kerja dalam proyek kelompok lebih terpantau.</p>
        <button type="button" class="btn-rm-primary" id="createTodoGroupEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah To-Do Group
        </button>
    </div>
<?php endif; ?>

<script>
    function updatePriority(id, checkbox) {
        const card = document.getElementById(`todoGroupCard_${id}`);
        if (card) card.classList.toggle('is-priority', checkbox.checked);

        fetch(`<?= base_url('StudentPlanning/update_prioritygroup') ?>/${id}`, {
            method: 'POST',
            body: JSON.stringify({ priority: checkbox.checked }),
            headers: { 'Content-Type': 'application/json' }
        }).then(() => {
            if (typeof window.syncHomePriorityLists === 'function') window.syncHomePriorityLists();
            if (typeof window.showToast === 'function') {
                window.showToast(checkbox.checked ? 'Ditambahkan ke Group Priority List.' : 'Dihapus dari Group Priority List.', 'success');
            }
        });
    }

    function updateSelesai(id, checkbox) {
        const card = document.getElementById(`todoGroupCard_${id}`);
        if (card) card.classList.toggle('is-done', checkbox.checked);

        fetch(`<?= base_url('StudentPlanning/update_selesaigroup') ?>/${id}`, {
            method: 'POST',
            body: JSON.stringify({ selesai: checkbox.checked }),
            headers: { 'Content-Type': 'application/json' }
        }).then(() => {
            if (typeof window.syncHomePriorityLists === 'function') window.syncHomePriorityLists();
            if (typeof window.showToast === 'function') {
                window.showToast(checkbox.checked ? 'To-Do Group ditandai selesai.' : 'Status selesai dibatalkan.', 'success');
            }
        });
    }

    (function () {
        function resetTodoGroupForm() {
            document.getElementById('id_todolistgroup').value = '';
            document.getElementById('catatanTodolistgroup').value = '';
            document.getElementById('keteranganTodolistgroup').value = '';
        }

        function openCreateTodoGroup() {
            resetTodoGroupForm();
            document.getElementById('todolistgroupForm').action = '/StudentPlanning/input_todolistgroup';
            document.getElementById('formTitleTodolistgroup').innerText = 'Tambah To-Do List Group';
            document.getElementById('submitButtonTodolistgrup').innerText = 'Simpan';
            window.navigateTo('inputTodoListLink');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createTodoGroupBtn')?.addEventListener('click', openCreateTodoGroup);
            document.getElementById('createTodoGroupEmptyBtn')?.addEventListener('click', openCreateTodoGroup);

            document.querySelectorAll('.editTodolistgrupBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_todolistgroup/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_todolistgroup').value = data.id_todolistgroup;
                            document.getElementById('catatanTodolistgroup').value = data.catatan;
                            document.getElementById('keteranganTodolistgroup').value = data.keterangan;
                            document.getElementById('todolistgroupForm').action = '/StudentPlanning/update_todolistgroup';
                            document.getElementById('formTitleTodolistgroup').innerText = 'Edit To-Do List Group';
                            document.getElementById('submitButtonTodolistgrup').innerText = 'Update';
                            window.navigateTo('inputTodoListLink');
                        });
                });
            });
        });
    })();
</script>
