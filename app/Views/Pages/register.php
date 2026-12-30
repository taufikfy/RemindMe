<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — RemindMe Student Planner</title>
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
                <!-- Form Pane -->
                <div class="col-lg-7 rm-auth-form-pane d-flex flex-column justify-content-center">
                    <div class="mb-4 d-lg-none">
                        <img src="<?= base_url('assets/images/logo-horizontal.png?v=3') ?>" alt="RemindMe Student Planner" style="height: 56px; width: auto; object-fit: contain;">
                    </div>

                    <div class="mb-4">
                        <span class="rm-badge rm-badge-green mb-2"><i class="bi bi-person-plus-fill"></i> Mulai Gratis</span>
                        <h1 class="fw-bold mb-1" style="font-size: 1.75rem; letter-spacing: -0.02em;">Buat Akun RemindMe</h1>
                        <p class="mb-0" style="color: var(--rm-text-muted); font-size: 0.92rem;">Daftar dalam hitungan detik untuk mengelola seluruh jadwal akademik Anda.</p>
                    </div>

                    <?php if (session()->getFlashdata('msg')): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3 py-2 px-3 mb-4" role="alert" style="font-size: 0.88rem;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span><?= esc(session()->getFlashdata('msg')) ?></span>
                        </div>
                    <?php endif; ?>

                    <form id="signupForm" method="POST" action="/auth/registerUser" class="d-flex flex-column gap-3">
                        <div>
                            <label for="registerNama" class="rm-form-label">Nama Lengkap</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-person rm-input-icon"></i>
                                <input id="registerNama" class="form-control rm-input" type="text" placeholder="Nama lengkap Anda" name="nama" required autocomplete="name">
                            </div>
                        </div>

                        <div>
                            <label for="registerEmail" class="rm-form-label">Email</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-envelope rm-input-icon"></i>
                                <input id="registerEmail" class="form-control rm-input" type="email" placeholder="nama@email.com" name="email" required autocomplete="email">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="rm-form-label">Password</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-lock rm-input-icon"></i>
                                <input id="password" name="password" class="form-control rm-input" style="padding-right: 2.75rem;" type="password" placeholder="Buat password" required autocomplete="new-password">
                                <button type="button" class="rm-pwd-toggle" id="togglePassword" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="confirmPassword" class="rm-form-label">Konfirmasi Password</label>
                            <div class="rm-auth-input-wrap">
                                <i class="bi bi-shield-lock rm-input-icon"></i>
                                <input id="confirmPassword" name="confirmPassword" class="form-control rm-input" style="padding-right: 2.75rem;" type="password" placeholder="Ulangi password" required autocomplete="new-password">
                                <button type="button" class="rm-pwd-toggle" id="toggleConfirmPassword" aria-label="Tampilkan konfirmasi password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div id="passwordMismatch" class="text-danger fw-medium mt-1" style="font-size: 0.82rem;"></div>
                        </div>

                        <button type="submit" class="btn-rm-primary w-100 py-2 mt-2" style="font-size: 0.96rem;">
                            <span>Create Account</span>
                            <i class="bi bi-check-lg"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3" style="border-top: 1px solid var(--rm-border); font-size: 0.9rem; color: var(--rm-text-secondary);">
                        Sudah punya akun?
                        <a href="/" class="fw-bold text-primary ms-1">Sign In</a>
                    </div>
                </div>

                <!-- Illustration Aside -->
                <div class="col-lg-5 rm-auth-aside d-none d-lg-flex">
                    <div>
                        <span class="rm-brand-pill">
                            <img src="<?= base_url('assets/images/logo-horizontal-outlined.png?v=5') ?>" alt="RemindMe Student Planner" class="rm-logo-auth">
                        </span>
                    </div>

                    <div class="text-center my-4 position-relative" style="z-index: 1;">
                        <img src="<?= base_url('assets/images/logo-vertical-outlined.png?v=5') ?>" class="rm-logo-vertical" alt="RemindMe Student Planner">
                    </div>

                    <div class="position-relative" style="z-index: 1;">
                        <h3 class="fw-bold mb-2" style="font-size: 1.25rem;">Lebih produktif setiap hari</h3>
                        <p class="mb-0" style="color: rgba(255,255,255,0.82); font-size: 0.88rem;">
                            Pantau prioritas tugas harian, jadwal ujian, dan catatan kuliah langsung dari dashboard modern Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('#signupForm');
            const passwordInput = document.querySelector('#password');
            const confirmPasswordInput = document.querySelector('#confirmPassword');
            const passwordMismatchError = document.querySelector('#passwordMismatch');
            const togglePassword = document.querySelector('#togglePassword');
            const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');

            function bindToggle(button, input) {
                button.addEventListener('click', function () {
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.className = 'bi bi-eye-slash';
                    } else {
                        input.type = 'password';
                        icon.className = 'bi bi-eye';
                    }
                });
            }

            bindToggle(togglePassword, passwordInput);
            bindToggle(toggleConfirmPassword, confirmPasswordInput);

            function validateMatch() {
                if (confirmPasswordInput.value && confirmPasswordInput.value !== passwordInput.value) {
                    confirmPasswordInput.classList.add('rm-input-error');
                    passwordMismatchError.textContent = 'Password dan Konfirmasi Password tidak cocok.';
                    return false;
                }
                confirmPasswordInput.classList.remove('rm-input-error');
                passwordMismatchError.textContent = '';
                return true;
            }

            confirmPasswordInput.addEventListener('input', validateMatch);
            passwordInput.addEventListener('input', validateMatch);

            form.addEventListener('submit', function (event) {
                if (confirmPasswordInput.value !== passwordInput.value) {
                    event.preventDefault();
                    confirmPasswordInput.classList.add('rm-input-error');
                    passwordMismatchError.textContent = 'Password dan Konfirmasi Password tidak cocok.';
                }
            });
        });
    </script>
</body>
</html>
