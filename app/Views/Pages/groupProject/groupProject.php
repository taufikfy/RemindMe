<!-- Group Project Hub -->
<div class="rm-page-header">
    <div>
        <h2 class="rm-page-heading"><i class="bi bi-people-fill text-primary"></i> Group Project</h2>
        <p class="rm-page-subtitle">Kelola kolaborasi proyek tim, pembagian tugas, dan jadwal rapat kelompok.</p>
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
    <div class="col">
        <a href="#" class="rm-hub-card" id="projectLink" data-nav="projectLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/project.jpg'); ?>" alt="Project" loading="lazy">
                <span class="rm-hub-badge"><?= isset($projects) ? count($projects) : 0 ?> Project</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Project</h5>
                    <p class="rm-hub-desc">Pantau status progres dan deadline proyek kelompok.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="todoListLink" data-nav="todoListLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/todoList.png'); ?>" alt="To-Do List Group" loading="lazy">
                <span class="rm-hub-badge"><?= isset($todolistgroup) ? count($todolistgroup) : 0 ?> To-Do</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">To-Do List Group</h5>
                    <p class="rm-hub-desc">Kelola daftar pekerjaan bersama &amp; prioritas tim.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="#" class="rm-hub-card" id="meetingLink" data-nav="meetingLink">
            <div class="rm-hub-media">
                <img src="<?= base_url('assets/images/meeting.png'); ?>" alt="Meeting" loading="lazy">
                <span class="rm-hub-badge"><?= isset($meeting) ? count($meeting) : 0 ?> Meeting</span>
            </div>
            <div class="rm-hub-body">
                <div>
                    <h5 class="rm-hub-title">Meeting</h5>
                    <p class="rm-hub-desc">Jadwalkan diskusi tim dan simpan notulensi rapat.</p>
                </div>
                <span class="rm-hub-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>
</div>
