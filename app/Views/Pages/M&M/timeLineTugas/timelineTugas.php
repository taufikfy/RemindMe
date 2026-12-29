<?php
    $palette = ['#2563eb', '#0891b2', '#f59e0b', '#4f46e5', '#0284c7', '#7c3aed', '#0d9488'];

    $colors = [];
    $timelineMap = [];
    foreach ($timelinetugas as $idx => $item) {
        $color = $palette[$idx % count($palette)];
        $colors[] = $color;
        if (!empty($item['deadline'])) {
            $timelineMap[$item['deadline']] = [
                'color' => $color,
                'title' => $item['matkul'],
            ];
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
        <h2 class="rm-page-heading"><i class="bi bi-calendar-range text-primary"></i> Timeline Tugas</h2>
        <p class="rm-page-subtitle">Pantau seluruh deadline tugas dalam tampilan daftar dan kalender bulanan interaktif.</p>
    </div>
    <button type="button" class="btn-rm-primary" id="createTimelineTugasBtn">
        <i class="bi bi-plus-lg"></i> Tambah Timeline
    </button>
</div>

<div class="row g-4">
    <!-- Task List Column -->
    <div class="col-12 col-lg-5">
        <div class="rm-card h-100">
            <div class="rm-card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0">Daftar Deadline</h5>
                    <span class="rm-badge rm-badge-green"><?= count($timelinetugas) ?> Tugas</span>
                </div>

                <?php if (!empty($timelinetugas)): ?>
                    <?php foreach ($timelinetugas as $index => $item): ?>
                        <div class="rm-timeline-item" style="border-left-color: <?= $colors[$index] ?>;">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h6 class="fw-bold mb-0" style="color: var(--rm-text);"><?= esc($item['matkul']) ?></h6>
                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                    <button type="button" class="btn-rm-icon editTimelinetugasBtn" style="width: 30px; height: 30px; font-size: 0.82rem;" data-id="<?= esc($item['id_timelinetugas']) ?>" title="Edit" aria-label="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_timelinetugas') ?>" method="post" class="d-inline" data-nav-after-submit="timeLineLink" data-confirm="Apakah Anda yakin ingin menghapus timeline tugas ini?">
                                        <input type="hidden" name="id_timelinetugas" value="<?= esc($item['id_timelinetugas']) ?>">
                                        <button type="submit" class="btn-rm-icon danger" style="width: 30px; height: 30px; font-size: 0.82rem;" title="Hapus" aria-label="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="mb-2 small" style="color: var(--rm-text-secondary);"><?= esc($item['deskripsi']) ?></p>
                            <span class="rm-badge rm-badge-gray" style="font-size: 0.72rem;">
                                <i class="bi bi-calendar-event"></i> Deadline: <?= esc($item['deadline']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4" style="color: var(--rm-text-muted);">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2 text-primary"></i>
                        <div class="fw-semibold">Belum ada timeline tugas</div>
                        <div class="small">Tambahkan deadline tugas untuk menandainya di kalender.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Interactive Calendar Column -->
    <div class="col-12 col-lg-7">
        <div class="rm-card h-100">
            <div class="rm-card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="tlPrevMonth" class="btn-rm-icon" aria-label="Bulan sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" id="tlNextMonth" class="btn-rm-icon" aria-label="Bulan berikutnya">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        <h5 id="tlMonthYear" class="fw-bold mb-0 ms-1"></h5>
                    </div>
                    <button type="button" id="tlTodayMonth" class="btn-rm-outline py-1 px-3" style="font-size: 0.82rem;">
                        Bulan Ini
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="rm-timeline-cal">
                        <thead>
                            <tr>
                                <th>Min</th>
                                <th>Sen</th>
                                <th>Sel</th>
                                <th>Rab</th>
                                <th>Kam</th>
                                <th>Jum</th>
                                <th>Sab</th>
                            </tr>
                        </thead>
                        <tbody id="tlCalendarBody"></tbody>
                    </table>
                </div>
                <div class="small mt-3" style="color: var(--rm-text-muted);">
                    <i class="bi bi-info-circle me-1"></i>Arahkan kursor pada tanggal berwarna untuk melihat mata kuliah deadline.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const timelineMap = <?= json_encode($timelineMap) ?>;
        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        let tlYear = new Date().getFullYear();
        let tlMonth = new Date().getMonth();

        function renderTimelineCalendar() {
            const titleEl = document.getElementById('tlMonthYear');
            const tbody = document.getElementById('tlCalendarBody');
            if (!titleEl || !tbody) return;

            titleEl.textContent = `${monthNames[tlMonth]} ${tlYear}`;
            tbody.innerHTML = '';

            const firstDay = new Date(tlYear, tlMonth, 1).getDay();
            const daysInMonth = new Date(tlYear, tlMonth + 1, 0).getDate();

            let row = document.createElement('tr');
            for (let i = 0; i < firstDay; i++) {
                const td = document.createElement('td');
                td.className = 'is-empty';
                row.appendChild(td);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${tlYear}-${String(tlMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const td = document.createElement('td');
                td.textContent = day;

                if (timelineMap[dateStr]) {
                    td.className = 'task-date';
                    td.style.backgroundColor = timelineMap[dateStr].color;
                    td.title = `Deadline: ${timelineMap[dateStr].title}`;
                }

                row.appendChild(td);
                if ((day + firstDay) % 7 === 0 && day < daysInMonth) {
                    tbody.appendChild(row);
                    row = document.createElement('tr');
                }
            }

            const remaining = (7 - ((daysInMonth + firstDay) % 7)) % 7;
            for (let i = 0; i < remaining; i++) {
                const td = document.createElement('td');
                td.className = 'is-empty';
                row.appendChild(td);
            }
            tbody.appendChild(row);
        }

        function resetTimelineForm() {
            document.getElementById('id_timelinetugas').value = '';
            document.getElementById('matkulTimelinetugas').value = '';
            document.getElementById('deskripsiTimelinetugas').value = '';
            document.getElementById('deadlineTimelinetugas').value = '';
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderTimelineCalendar();

            document.getElementById('tlPrevMonth')?.addEventListener('click', function () {
                tlMonth--;
                if (tlMonth < 0) { tlMonth = 11; tlYear--; }
                renderTimelineCalendar();
            });
            document.getElementById('tlNextMonth')?.addEventListener('click', function () {
                tlMonth++;
                if (tlMonth > 11) { tlMonth = 0; tlYear++; }
                renderTimelineCalendar();
            });
            document.getElementById('tlTodayMonth')?.addEventListener('click', function () {
                const now = new Date();
                tlYear = now.getFullYear();
                tlMonth = now.getMonth();
                renderTimelineCalendar();
            });

            document.getElementById('createTimelineTugasBtn')?.addEventListener('click', function () {
                resetTimelineForm();
                document.getElementById('timelinetugasForm').action = '/StudentPlanning/input_timelinetugas';
                document.getElementById('formTitleTimelinetugas').innerText = 'Tambah Timeline Tugas';
                document.getElementById('submitButtonTimelinetugas').innerText = 'Simpan';
                window.navigateTo('inputTimelineTugas');
            });

            document.querySelectorAll('.editTimelinetugasBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    fetch(`/StudentPlanning/get_timelinetugas/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('id_timelinetugas').value = data.id_timelinetugas;
                            document.getElementById('matkulTimelinetugas').value = data.matkul;
                            document.getElementById('deskripsiTimelinetugas').value = data.deskripsi;
                            document.getElementById('deadlineTimelinetugas').value = data.deadline;
                            document.getElementById('timelinetugasForm').action = '/StudentPlanning/update_timelinetugas';
                            document.getElementById('formTitleTimelinetugas').innerText = 'Edit Timeline Tugas';
                            document.getElementById('submitButtonTimelinetugas').innerText = 'Update';
                            window.navigateTo('inputTimelineTugas');
                        });
                });
            });
        });
    })();
</script>
