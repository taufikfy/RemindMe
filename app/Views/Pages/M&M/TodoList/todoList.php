<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-check2-square text-primary"></i> To-Do List</h2>
        <p class="rm-page-subtitle">Atur daftar tugas harian Anda, tandai prioritas agar tampil di Home.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createTodoUserBtn">
        <i class="bi bi-plus-lg"></i> Tambah To-Do
    </button>
</div>

<?php if (!empty($todolistuser)): ?>
    <div class="row g-3">
        <?php foreach ($todolistuser as $item): ?>
            <?php
                $isPriority = !empty($item['priority']);
                $isDone = !empty($item['selesai']);
            ?>
            <div class="col-12 col-md-6">
                <div class="rm-todo-card rm-todo-user-card <?= $isPriority ? 'is-priority' : '' ?> <?= $isDone ? 'is-done' : '' ?>" id="todoUserCard_<?= esc($item['id_todolistuser']) ?>" data-catatan="<?= esc($item['catatan']) ?>" data-keterangan="<?= esc($item['keterangan']) ?>">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div class="min-w-0">
                            <h5 class="rm-todo-title mb-1"><?= esc($item['catatan']) ?></h5>
                            <p class="rm-todo-desc"><?= esc($item['keterangan']) ?></p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button" class="btn-rm-icon editTodolistuserBtn" data-id="<?= esc($item['id_todolistuser']) ?>" title="Edit" aria-label="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('StudentPlanning/delete_todolistuser') ?>" method="post" class="d-inline" data-nav-after-submit="todoListMMLink" data-confirm="Apakah Anda yakin ingin menghapus To-Do List ini?">
                                <input type="hidden" name="id_todolistuser" value="<?= esc($item['id_todolistuser']) ?>">
                                <button type="submit" class="btn-rm-icon danger" title="Hapus" aria-label="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3" style="border-top: 1px solid var(--rm-border);">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="priorityUser_<?= esc($item['id_todolistuser']) ?>" <?= $isPriority ? 'checked' : '' ?> onchange="updatePriorityUser(<?= (int) $item['id_todolistuser'] ?>, this)">
                            <label class="form-check-label small fw-semibold" style="color: var(--rm-text-secondary);" for="priorityUser_<?= esc($item['id_todolistuser']) ?>">
                                <i class="bi bi-star-fill text-warning me-1"></i>Priority
                            </label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="selesaiUser_<?= esc($item['id_todolistuser']) ?>" <?= $isDone ? 'checked' : '' ?> onchange="updateSelesaiUser(<?= (int) $item['id_todolistuser'] ?>, this)">
                            <label class="form-check-label small fw-semibold" style="color: var(--rm-text-secondary);" for="selesaiUser_<?= esc($item['id_todolistuser']) ?>">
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
        <div class="rm-empty-icon"><i class="bi bi-check2-square"></i></div>
        <div class="rm-empty-title">Belum ada To-Do List</div>
        <p class="rm-empty-text">Mulai buat daftar pekerjaan harian Anda untuk tetap fokus dan terorganisir.</p>
        <button type="button" class="btn-rm-primary" id="createTodoUserEmptyBtn">
            <i class="bi bi-plus-lg"></i> Tambah To-Do
        </button>
    </div>
<?php endif; ?>

<script>
    function updatePriorityUser(id, checkbox) {
        const card = document.getElementById(`todoUserCard_${id}`);
        if (card) card.classList.toggle('is-priority', checkbox.checked);

        fetch(`<?= base_url('StudentPlanning/update_priorityuser') ?>/${id}`, {
            method: 'POST',
            body: JSON.stringify({ priorityUser: checkbox.checked }),
            headers: { 'Content-Type': 'application/json' }
        }).then(() => {
            if (typeof window.syncHomePriorityLists === 'function') window.syncHomePriorityLists();
            if (typeof window.showToast === 'function') {
                window.showToast(checkbox.checked ? 'Ditambahkan ke Priority List.' : 'Dihapus dari Priority List.', 'success');
            }
        });
    }

    function updateSelesaiUser(id, checkbox) {
        const card = document.getElementById(`todoUserCard_${id}`);
        if (card) card.classList.toggle('is-done', checkbox.checked);

        fetch(`<?= base_url('StudentPlanning/update_selesaiuser') ?>/${id}`, {
            method: 'POST',
            body: JSON.stringify({ selesaiUser: checkbox.checked }),
            headers: { 'Content-Type': 'application/json' }
        }).then(() => {
            if (typeof window.syncHomePriorityLists === 'function') window.syncHomePriorityLists();
            if (typeof window.showToast === 'function') {
                window.showToast(checkbox.checked ? 'To-Do ditandai selesai.' : 'Status selesai dibatalkan.', 'success');
            }
        });
    }

    (function () {
        function resetTodoUserForm() {
            document.getElementById('id_todolistuser').value = '';
            document.getElementById('catatanTodolistuser').value = '';
            document.getElementById('keteranganTodolistuser').value = '';
        }

        function openCreateTodoUser() {
            resetTodoUserForm();
            document.getElementById('todolistuserForm').action = '/StudentPlanning/input_todolistuser';
            document.getElementById('formTitleTodolistuser').innerText = 'Tambah To-Do List';
            document.getElementById('submitButtonTodolistuser').innerText = 'Simpan';
            window.navigateTo('inputTodoListMMLink');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('createTodoUserBtn')?.addEventListener('click', openCreateTodoUser);
            document.getElementById('createTodoUserEmptyBtn')?.addEventListener('click', openCreateTodoUser);

            document.querySelectorAll('.editTodolistuserBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_todolistuser/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_todolistuser').value = data.id_todolistuser;
                            document.getElementById('catatanTodolistuser').value = data.catatan;
                            document.getElementById('keteranganTodolistuser').value = data.keterangan;
                            document.getElementById('todolistuserForm').action = '/StudentPlanning/update_todolistuser';
                            document.getElementById('formTitleTodolistuser').innerText = 'Edit To-Do List';
                            document.getElementById('submitButtonTodolistuser').innerText = 'Update';
                            window.navigateTo('inputTodoListMMLink');
                        });
                });
            });
        });
    })();
</script>
