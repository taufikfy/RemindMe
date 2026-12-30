<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — RemindMe Student Planner</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/remindme.css?v=10') ?>">
</head>
<body class="rm-auth-body">
    <main class="rm-auth-shell">
        <div class="rm-auth-card">
            <div class="row g-0">
                <!-- Left Brand Showcase -->
                <div class="col-lg-5 rm-auth-aside d-none d-lg-flex">
                    <div>
                        <div class="text-center mb-4">
                            <img src="<?= base_url('assets/images/logo-vertical-outlined.png?v=5') ?>" alt="RemindMe Student Planner" class="rm-logo-vertical" style="max-height: 195px;">
                        </div>
                        <h2 class="fw-bold mb-2" style="font-size: 1.45rem; line-height: 1.3;">
                            Atur jadwal kuliah, tugas, dan proyek dalam satu tempat.
                        </h2>
                        <p class="mb-4" style="color: rgba(255,255,255,0.82); font-size: 0.9rem;">
                            Tetap fokus dan terorganisir sepanjang semester dengan pengingat prioritas, timeline deadline, dan ruang kolaborasi tim.
                        </p>
                    </div>
                    <div class="d-flex flex-column gap-3 position-relative" style="z-index: 1;">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:36px;height:36px;background:rgba(255,255,255,0.14);">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </span>
                            <span style="font-size:0.88rem;color:rgba(255,255,255,0.92);">Manajemen mata kuliah, materi & catatan</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:36px;height:36px;background:rgba(255,255,255,0.14);">
                                <i class="bi bi-kanban-fill"></i>
                            </span>
                            <span style="font-size:0.88rem;color:rgba(255,255,255,0.92);">Group project, meeting & to-do list tim</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:36px;height:36px;background:rgba(255,255,255,0.14);">
                                <i class="bi bi-calendar-event-fill"></i>
                            </span>
                            <span style="font-size:0.88rem;color:rgba(255,255,255,0.92);">Kalender akademik & timeline tugas visual</span>
                        </div>
                    </div>
                </div>

                <!-- Right Login Form -->
                <div class="col-lg-7 rm-auth-form-pane d-flex flex-column justify-content-center">
                    <div class="text-center mb-4 d-lg-none">
                        <img src="<?= base_url('assets/images/logo-vertical.png?v=5') ?>" alt="RemindMe Student Planner" style="max-height: 125px; width: auto; object-fit: contain;">
                    </div>

                    <div class="mb-4">
                        <span class="rm-badge rm-badge-green mb-2"><i class="bi bi-stars"></i> Selamat Datang Kembali</span>
                        <h1 class="fw-bold mb-1" style="font-size: 1.75rem; letter-spacing: -0.02em;">Sign In ke Akun Anda</h1>
                        <p class="mb-0" style="color: var(--rm-text-muted); font-size: 0.92rem;">Masukkan email dan password untuk melanjutkan perencanaan kuliah Anda.</p>
                    </div>

                    <?php if (session()->getFlashdata('success_msg')): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 py-2 px-3 mb-4" role="alert" style="font-size: 0.88rem;">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><?= esc(session()->getFlashdata('success_msg')) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('msg')): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3 py-2 px-3 mb-4" role="alert" style="font-size: 0.88rem;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span><?= esc(session()->getFlashdata('msg')) ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="/auth/loginUser" method="post" class="d-flex flex-column gap-3">
                        <div>
                            <label for="loginEmail" class="rm-form-label">Email</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-envelope rm-input-icon"></i>
                                <input id="loginEmail" class="form-control rm-input" type="email" name="email" placeholder="nama@email.com" required autocomplete="email">
                            </div>
                        </div>

                        <div>
                            <label for="loginPassword" class="rm-form-label">Password</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-lock rm-input-icon"></i>
                                <input id="loginPassword" class="form-control rm-input" style="padding-right: 2.75rem;" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                                <button type="button" class="rm-pwd-toggle" id="toggleLoginPassword" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-rm-primary w-100 py-2 mt-2" style="font-size: 0.96rem;">
                            <span>Login</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <form action="/auth/demoLogin" method="post" class="mt-2">
                        <button type="submit" class="btn btn-outline-success w-100 py-2 fw-semibold rounded-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 0.9rem;">
                            <i class="bi bi-stars"></i>
                            <span>Coba Akun Demo (1 Klik — Tanpa Daftar)</span>
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3" style="border-top: 1px solid var(--rm-border); font-size: 0.9rem; color: var(--rm-text-secondary);">
                        Belum punya akun?
                        <a href="/register" class="fw-bold text-primary ms-1">Sign Up sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.getElementById('toggleLoginPassword')?.addEventListener('click', function () {
            const input = document.getElementById('loginPassword');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
    </script>
</body>
</html>
