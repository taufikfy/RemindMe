<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RemindMe — Student Planner</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/remindme.css?v=11') ?>">
    <script>
        (function () {
            const saved = localStorage.getItem('rm_theme');
            if (saved === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body>
    <?php
        $userNama = $user['nama'] ?? 'Mahasiswa';
        $userEmail = $user['email'] ?? '';
        $userPic = $user['profile_picture'] ?? '';
        $hasAvatar = !empty($userPic) && is_file(FCPATH . 'uploads/' . $userPic);
        $userInitial = strtoupper(mb_substr(trim($userNama ?: 'M'), 0, 1));
    ?>
    <div class="rm-shell">
        <!-- Mobile Sidebar Backdrop -->
        <div class="rm-backdrop" id="rmBackdrop"></div>

        <!-- Sidebar Navigation -->
        <aside class="rm-sidebar" id="rmSidebar" aria-label="Navigasi Utama">
            <div class="rm-sidebar-brand">
                <a href="#" class="rm-brand-pill" data-nav="homeLink" title="RemindMe Student Planner">
                    <img src="<?= base_url('assets/images/logo-horizontal-outlined.png?v=5') ?>" alt="RemindMe Student Planner" class="rm-logo-horizontal">
                </a>
                <button type="button" class="rm-sidebar-close" id="rmSidebarClose" aria-label="Tutup menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <nav class="rm-sidebar-nav">
                <div class="rm-nav-section-label">Menu Utama</div>
                <a href="#" class="rm-nav-item" id="homeLink" data-nav="homeLink">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
                <a href="#" class="rm-nav-item" id="managementLink" data-nav="managementLink">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Manajemen &amp; Monitoring</span>
                </a>
                <a href="#" class="rm-nav-item" id="groupLink" data-nav="groupLink">
                    <i class="bi bi-people"></i>
                    <span>Group Project</span>
                </a>
                <a href="#" class="rm-nav-item" id="calendarLink" data-nav="calendarLink">
                    <i class="bi bi-calendar3"></i>
                    <span>Kalender</span>
                </a>

                <div class="rm-nav-section-label">Akun &amp; Informasi</div>
                <a href="#" class="rm-nav-item" id="profileLink" data-nav="profileLink">
                    <i class="bi bi-person-circle"></i>
                    <span>Profile</span>
                </a>
                <a href="#" class="rm-nav-item d-md-none" data-nav="aboutUsLink">
                    <i class="bi bi-info-circle"></i>
                    <span>About Us</span>
                </a>
                <a href="#" class="rm-nav-item d-md-none" data-nav="contactUsLink">
                    <i class="bi bi-chat-dots"></i>
                    <span>Contact Us</span>
                </a>
            </nav>

            <div class="rm-sidebar-footer">
                <div class="dropup w-100">
                    <button type="button" class="rm-user-mini w-100 border-0 text-start" id="rmUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if ($hasAvatar): ?>
                            <img src="<?= base_url('uploads/' . esc($userPic)) ?>" alt="Avatar" class="rm-avatar-sm">
                        <?php else: ?>
                            <span class="rm-avatar-sm"><?= esc($userInitial) ?></span>
                        <?php endif; ?>
                        <div class="rm-user-mini-info">
                            <div class="rm-user-mini-name"><?= esc($userNama) ?></div>
                            <div class="rm-user-mini-email"><?= esc($userEmail) ?></div>
                        </div>
                        <i class="bi bi-chevron-expand" style="font-size: 0.85rem; opacity: 0.75;"></i>
                    </button>
                    <ul class="dropdown-menu rm-user-dropdown-menu w-100 mb-2" aria-labelledby="rmUserDropdown">
                        <li>
                            <a class="dropdown-item rm-user-dropdown-item" href="#" data-nav="profileLink">
                                <i class="bi bi-person-circle"></i>
                                <span>Lihat Profile</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1" style="border-color: rgba(255,255,255,0.1);"></li>
                        <li>
                            <a class="dropdown-item rm-user-dropdown-item danger" href="/logout" onclick="localStorage.removeItem('clickedLinkId');">
                                <i class="bi bi-box-arrow-left"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="rm-main">
            <!-- Sticky Topbar -->
            <header class="rm-topbar">
                <div class="rm-topbar-left">
                    <button type="button" class="rm-menu-toggle" id="rmMenuToggle" aria-label="Buka menu navigasi">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="rm-topbar-title" id="rmPageTitle">Home</h1>
                </div>
                <div class="rm-topbar-right">
                    <a class="rm-topbar-link" href="#" id="aboutUsLink" data-nav="aboutUsLink">
                        <i class="bi bi-info-circle"></i>
                        <span>About Us</span>
                    </a>
                    <a class="rm-topbar-link" href="#" id="contactUsLink" data-nav="contactUsLink">
                        <i class="bi bi-chat-dots"></i>
                        <span>Contact Us</span>
                    </a>
                    <button type="button" class="rm-theme-btn" id="rmThemeToggle" title="Ganti tema terang/gelap" aria-label="Ganti tema">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                </div>
            </header>

            <!-- Active Section Content -->
            <main class="rm-content-wrap" id="mainContent">
                <!-- About Us -->
                <section class="aboutUsLink-content content hidden">
                    <div class="rm-page-header">
                        <div>
                            <h2 class="rm-page-heading"><i class="bi bi-info-circle text-primary"></i> About RemindMe</h2>
                            <p class="rm-page-subtitle">Mengenal platform Student Planner untuk membantu produktivitas akademik Anda.</p>
                        </div>
                    </div>
                    <div class="rm-card">
                        <div class="rm-card-body p-4 p-md-5">
                            <div class="mb-4">
                                <img src="<?= base_url('assets/images/logo-horizontal.png?v=3') ?>" alt="RemindMe Student Planner" class="rm-logo-for-light" style="height: 66px; width: auto; object-fit: contain;">
                                <img src="<?= base_url('assets/images/logo-horizontal-outlined.png?v=5') ?>" alt="RemindMe Student Planner" class="rm-logo-for-dark" style="height: 66px; width: auto; object-fit: contain;">
                            </div>
                            <h3 class="fw-bold mb-3">Apa itu RemindMe?</h3>
                            <p style="color: var(--rm-text-secondary); line-height: 1.75;">
                                <strong>RemindMe</strong> adalah aplikasi <em>student planner</em> berbasis web yang dirancang khusus untuk membantu mahasiswa mengelola seluruh kebutuhan akademik secara rapi, terstruktur, dan terpusat.
                            </p>
                            <p style="color: var(--rm-text-secondary); line-height: 1.75;">
                                Mulai dari penjadwalan kuliah, jadwal ujian, target belajar mandiri, pengelolaan mata kuliah beserta materi dan catatan, hingga kolaborasi proyek kelompok dan kalender pribadi — semuanya tersedia dalam satu antarmuka yang ringan dan responsif.
                            </p>
                            <div class="row g-3 mt-3">
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: var(--rm-primary-softer); border: 1px solid var(--rm-primary-border);">
                                        <i class="bi bi-calendar-check fs-4 text-primary d-block mb-2"></i>
                                        <h6 class="fw-bold mb-1">Terjadwal Rapi</h6>
                                        <p class="mb-0 small" style="color: var(--rm-text-secondary);">Pantau kelas, ujian, dan deadline tugas tanpa takut terlewat.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: var(--rm-secondary-soft); border: 1px solid #cce3ea;">
                                        <i class="bi bi-people fs-4 text-third d-block mb-2"></i>
                                        <h6 class="fw-bold mb-1">Kolaborasi Tim</h6>
                                        <p class="mb-0 small" style="color: var(--rm-text-secondary);">Kelola progres proyek kelompok, rapat, dan daftar tugas bersama.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: var(--rm-warning-soft); border: 1px solid #fde68a;">
                                        <i class="bi bi-star fs-4 text-warning d-block mb-2"></i>
                                        <h6 class="fw-bold mb-1">Fokus Prioritas</h6>
                                        <p class="mb-0 small" style="color: var(--rm-text-secondary);">Tandai tugas penting agar langsung tampil di halaman utama Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Contact Us -->
                <section class="contactUsLink-content content hidden">
                    <div class="rm-page-header">
                        <div>
                            <h2 class="rm-page-heading"><i class="bi bi-chat-dots text-primary"></i> Contact Us</h2>
                            <p class="rm-page-subtitle">Kirimkan masukan, saran, atau pertanyaan Anda kepada tim RemindMe.</p>
                        </div>
                    </div>
                    <form action="/StudentPlanning/input_message" method="post" class="rm-form-card" data-nav-after-submit="messageLink">
                        <input type="hidden" name="id_message" id="id_message">
                        <div class="mb-4">
                            <label for="message" class="rm-form-label">Pesan Anda</label>
                            <textarea class="form-control rm-input" rows="7" name="message" id="message" placeholder="Tuliskan pesan, kendala, atau saran pengembangan fitur di sini..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn-rm-outline" data-nav="homeLink">Batal</button>
                            <button type="submit" class="btn-rm-primary">
                                <i class="bi bi-send-fill"></i>
                                <span>Kirim Pesan</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Message Confirmation -->
                <section class="messageLink-content content hidden">
                    <div class="rm-form-card text-center py-5">
                        <div class="rm-empty-icon mx-auto mb-3" style="width: 72px; height: 72px; border-radius: 50%; font-size: 2rem;">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-2">Pesan Berhasil Terkirim</h3>
                        <p class="mb-4" style="color: var(--rm-text-muted);">Terima kasih telah menghubungi tim RemindMe. Masukan Anda sangat berarti bagi kami.</p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <button type="button" class="btn-rm-outline" data-nav="homeLink">Kembali ke Home</button>
                            <button type="button" class="btn-rm-primary" data-nav="contactUsLink">
                                <i class="bi bi-plus-lg"></i>
                                <span>Buat Pesan Baru</span>
                            </button>
                        </div>
                    </div>
                </section>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <!-- Global Toast Notification Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" id="rmToastContainer" style="z-index: 1090;"></div>

    <!-- Global Delete Confirmation Modal -->
    <div class="modal fade" id="rmConfirmModal" tabindex="-1" aria-labelledby="rmConfirmModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-body text-center p-4">
                    <div class="rm-empty-icon mx-auto mb-3" style="background: var(--rm-danger-soft); color: var(--rm-danger); width: 54px; height: 54px; border-radius: 50%;">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="rmConfirmModalTitle">Konfirmasi Hapus</h5>
                    <p class="small mb-4" id="rmConfirmModalMessage" style="color: var(--rm-text-muted);">Apakah Anda yakin ingin menghapus data ini?</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn-rm-outline flex-grow-1" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger rounded-3 fw-semibold flex-grow-1" id="rmConfirmModalSubmit">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Global AI Assistant Modal -->
    <div class="modal fade" id="rmAiModal" tabindex="-1" aria-labelledby="rmAiModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="rmAiModalTitle">
                        <i class="bi bi-stars text-primary"></i>
                        <span>RemindMe AI</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4" id="rmAiModalBody"></div>
                <div class="modal-footer border-top px-4 py-3 d-none" id="rmAiModalFooter"></div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- SPA Navigation & Responsive Sidebar Controller -->
    <script>
        (function () {
            const SECTION_META = {
                homeLink:                    { title: 'Home', parent: 'homeLink' },
                profileLink:                 { title: 'Profile', parent: 'profileLink' },
                managementLink:              { title: 'Manajemen & Monitoring', parent: 'managementLink' },
                jadwalKuliahLink:            { title: 'Jadwal Kuliah', parent: 'managementLink' },
                createJadwalKuliah:          { title: 'Form Jadwal Kuliah', parent: 'managementLink' },
                jadwalUjianLink:             { title: 'Jadwal Ujian', parent: 'managementLink' },
                createJadwalUjian:           { title: 'Form Jadwal Ujian', parent: 'managementLink' },
                belajarLink:                 { title: 'Jadwal Belajar', parent: 'managementLink' },
                inputBelajarLink:            { title: 'Form Jadwal Belajar', parent: 'managementLink' },
                mataKuliahLink:              { title: 'Mata Kuliah', parent: 'managementLink' },
                inputMataKuliahLink:         { title: 'Tambah Mata Kuliah', parent: 'managementLink' },
                detailMataKuliahLink:        { title: 'Materi Mata Kuliah', parent: 'managementLink' },
                inputDetailMataKuliahLink:   { title: 'Upload Materi', parent: 'managementLink' },
                catatanLink:                 { title: 'Catatan Mata Kuliah', parent: 'managementLink' },
                inputCatatanLink:            { title: 'Form Catatan', parent: 'managementLink' },
                tugasLink:                   { title: 'Tugas', parent: 'managementLink' },
                createTugas:                 { title: 'Form Tugas', parent: 'managementLink' },
                timeLineLink:                { title: 'Timeline Tugas', parent: 'managementLink' },
                inputTimelineTugas:          { title: 'Form Timeline Tugas', parent: 'managementLink' },
                todoListMMLink:              { title: 'To-Do List', parent: 'managementLink' },
                inputTodoListMMLink:         { title: 'Form To-Do List', parent: 'managementLink' },
                groupLink:                   { title: 'Group Project', parent: 'groupLink' },
                projectLink:                 { title: 'Daftar Project', parent: 'groupLink' },
                inputProjectLink:            { title: 'Form Project', parent: 'groupLink' },
                todoListLink:                { title: 'To-Do List Group', parent: 'groupLink' },
                inputTodoListLink:           { title: 'Form To-Do List Group', parent: 'groupLink' },
                meetingLink:                 { title: 'Jadwal Meeting', parent: 'groupLink' },
                inputMeetingLink:            { title: 'Form Meeting', parent: 'groupLink' },
                calendarLink:                { title: 'Kalender', parent: 'calendarLink' },
                aboutUsLink:                 { title: 'About Us', parent: 'aboutUsLink' },
                contactUsLink:               { title: 'Contact Us', parent: 'contactUsLink' },
                messageLink:                 { title: 'Pesan Terkirim', parent: 'contactUsLink' }
            };

            function closeSidebar() {
                const sidebar = document.getElementById('rmSidebar');
                const backdrop = document.getElementById('rmBackdrop');
                if (sidebar) sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('show');
            }

            function openSidebar() {
                const sidebar = document.getElementById('rmSidebar');
                const backdrop = document.getElementById('rmBackdrop');
                if (sidebar) sidebar.classList.add('open');
                if (backdrop) backdrop.classList.add('show');
            }

            window.navigateTo = function (sectionId, options = {}) {
                const mainContent = document.getElementById('mainContent');
                if (!mainContent || !sectionId) return;

                const target = mainContent.querySelector(`.${sectionId}-content`);
                if (!target) return;

                mainContent.querySelectorAll('.content').forEach(el => el.classList.add('hidden'));
                target.classList.remove('hidden');

                const meta = SECTION_META[sectionId] || { title: 'RemindMe', parent: sectionId };
                const titleEl = document.getElementById('rmPageTitle');
                if (titleEl) titleEl.textContent = meta.title;

                // Update active highlight on sidebar and topbar
                document.querySelectorAll('.rm-nav-item, .rm-topbar-link').forEach(el => {
                    el.classList.remove('active');
                    if (el.getAttribute('data-nav') === meta.parent) {
                        el.classList.add('active');
                    }
                });

                if (options.save !== false) {
                    localStorage.setItem('clickedLinkId', sectionId);
                }

                closeSidebar();
                window.scrollTo({ top: 0, behavior: 'instant' });
            };

            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('rmMenuToggle')?.addEventListener('click', openSidebar);
                document.getElementById('rmSidebarClose')?.addEventListener('click', closeSidebar);
                document.getElementById('rmBackdrop')?.addEventListener('click', closeSidebar);

                // Delegated navigation click handler
                document.addEventListener('click', function (e) {
                    const navEl = e.target.closest('[data-nav]');
                    if (!navEl) return;
                    const targetId = navEl.getAttribute('data-nav');
                    if (!targetId) return;
                    e.preventDefault();
                    window.navigateTo(targetId);
                });

                // Persist return view before form submission
                document.addEventListener('submit', function (e) {
                    const form = e.target.closest('form[data-nav-after-submit]');
                    if (!form) return;
                    const nextView = form.getAttribute('data-nav-after-submit');
                    if (nextView) {
                        localStorage.setItem('clickedLinkId', nextView);
                    }
                });

                // Restore previous view or default to Home
                const saved = localStorage.getItem('clickedLinkId');
                if (saved && document.querySelector(`#mainContent .${saved}-content`)) {
                    window.navigateTo(saved, { save: false });
                } else {
                    window.navigateTo('homeLink', { save: false });
                }

                // Dark Mode Toggle
                const themeBtn = document.getElementById('rmThemeToggle');
                function updateThemeIcon() {
                    if (!themeBtn) return;
                    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                    themeBtn.querySelector('i').className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
                }
                updateThemeIcon();
                themeBtn?.addEventListener('click', function () {
                    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                    if (isDark) {
                        document.documentElement.removeAttribute('data-theme');
                        localStorage.setItem('rm_theme', 'light');
                    } else {
                        document.documentElement.setAttribute('data-theme', 'dark');
                        localStorage.setItem('rm_theme', 'dark');
                    }
                    updateThemeIcon();
                });

                // Global Toast Helper
                window.showToast = function (message, type = 'success') {
                    const container = document.getElementById('rmToastContainer');
                    if (!container || !message) return;
                    const isError = type === 'error';
                    const toastEl = document.createElement('div');
                    toastEl.className = 'toast align-items-center border-0 shadow-lg rounded-3 show';
                    toastEl.style.background = isError ? '#dc2626' : '#16a34a';
                    toastEl.style.color = '#ffffff';
                    toastEl.setAttribute('role', 'alert');
                    toastEl.innerHTML = `
                        <div class="d-flex align-items-center px-3 py-2">
                            <i class="bi ${isError ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill'} me-2"></i>
                            <div class="toast-body p-0 fw-semibold small flex-grow-1"></div>
                            <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    `;
                    toastEl.querySelector('.toast-body').textContent = message;
                    container.appendChild(toastEl);
                    const bsToast = new bootstrap.Toast(toastEl, { delay: 3400 });
                    bsToast.show();
                    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
                };

                <?php if (session()->getFlashdata('toast_success')): ?>
                    window.showToast(<?= json_encode(session()->getFlashdata('toast_success')) ?>, 'success');
                <?php endif; ?>
                <?php if (session()->getFlashdata('toast_error')): ?>
                    window.showToast(<?= json_encode(session()->getFlashdata('toast_error')) ?>, 'error');
                <?php endif; ?>

                // Global Confirm Delete Modal (replaces browser confirm())
                let pendingConfirmAction = null;
                const confirmModalEl = document.getElementById('rmConfirmModal');
                const confirmModal = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;

                window.openConfirmModal = function (message, onConfirm) {
                    if (!confirmModal) {
                        if (window.confirm(message)) onConfirm();
                        return;
                    }
                    document.getElementById('rmConfirmModalMessage').textContent = message || 'Apakah Anda yakin ingin menghapus data ini?';
                    pendingConfirmAction = onConfirm;
                    confirmModal.show();
                };

                document.getElementById('rmConfirmModalSubmit')?.addEventListener('click', function () {
                    if (typeof pendingConfirmAction === 'function') {
                        const fn = pendingConfirmAction;
                        pendingConfirmAction = null;
                        confirmModal?.hide();
                        fn();
                    }
                });

                document.addEventListener('submit', function (e) {
                    const form = e.target.closest('form[data-confirm]');
                    if (!form || form.dataset.confirmed === 'true') return;
                    e.preventDefault();
                    const msg = form.getAttribute('data-confirm');
                    window.openConfirmModal(msg, function () {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    });
                });

                // Reusable AI Modal Helpers
                const aiModalEl = document.getElementById('rmAiModal');
                const aiModal = aiModalEl ? new bootstrap.Modal(aiModalEl) : null;

                window.openAiModal = function (title, bodyHtml, footerHtml = '') {
                    if (!aiModal) return;
                    const titleEl = document.getElementById('rmAiModalTitle');
                    const bodyEl = document.getElementById('rmAiModalBody');
                    const footerEl = document.getElementById('rmAiModalFooter');
                    if (titleEl) titleEl.innerHTML = `<i class="bi bi-stars text-primary"></i><span>${title}</span>`;
                    if (bodyEl) bodyEl.innerHTML = bodyHtml;
                    if (footerEl) {
                        if (footerHtml) {
                            footerEl.innerHTML = footerHtml;
                            footerEl.classList.remove('d-none');
                        } else {
                            footerEl.innerHTML = '';
                            footerEl.classList.add('d-none');
                        }
                    }
                    aiModal.show();
                };

                window.hideAiModal = function () {
                    aiModal?.hide();
                };

                window.aiLoadingHtml = function (msg = 'Gemini AI sedang menganalisis...') {
                    return `<div class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <div class="fw-semibold" style="color: var(--rm-text);">${msg}</div>
                        <div class="small mt-1" style="color: var(--rm-text-muted);">Mohon tunggu sebentar</div>
                    </div>`;
                };

                window.aiEscapeHtml = function (s) {
                    return String(s ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                };
            });
        })();
    </script>
</body>
</html>
