<?php
    $pNama     = $user['nama'] ?? '';
    $pUsername = $user['username'] ?? '';
    $pPassword = $user['password'] ?? '';
    $pEmail    = $user['email'] ?? '';
    $pSemester = $user['semester'] ?? '';
    $pNim      = $user['nim'] ?? '';
    $pProdi    = $user['prodi'] ?? '';
    $pInstansi = $user['instansi'] ?? '';
    $pPic      = $user['profile_picture'] ?? '';
    $pHasPic   = !empty($pPic) && is_file(FCPATH . 'uploads/' . $pPic);
    $pInitial  = strtoupper(mb_substr(trim($pNama ?: 'M'), 0, 1));
?>

<div class="rm-page-header">
    <div>
        <h2 class="rm-page-heading"><i class="bi bi-person-circle text-primary"></i> Profile Mahasiswa</h2>
        <p class="rm-page-subtitle">Perbarui foto profil, data akademik, dan informasi akun Anda.</p>
    </div>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 rounded-4 py-2 px-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('message')) ?></span>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Left Identity & Avatar Card -->
    <div class="col-12 col-lg-4">
        <div class="rm-card h-100">
            <div class="rm-card-body text-center py-4 px-4 d-flex flex-column align-items-center justify-content-center">
                <div class="mb-3">
                    <?php if ($pHasPic): ?>
                        <img src="<?= base_url('uploads/' . esc($pPic)) ?>" class="rm-avatar-lg" alt="Foto Profil">
                    <?php else: ?>
                        <div class="rm-avatar-lg"><?= esc($pInitial) ?></div>
                    <?php endif; ?>
                </div>

                <h4 class="fw-bold mb-1" style="color: var(--rm-text);"><?= esc($pNama ?: 'Mahasiswa') ?></h4>
                <p class="small mb-3" style="color: var(--rm-text-muted);"><?= esc($pEmail) ?></p>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <?php if (!empty($pSemester)): ?>
                        <span class="rm-badge rm-badge-green"><i class="bi bi-mortarboard"></i> Semester <?= esc($pSemester) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($pProdi)): ?>
                        <span class="rm-badge rm-badge-teal"><i class="bi bi-building"></i> <?= esc($pProdi) ?></span>
                    <?php endif; ?>
                </div>

                <form id="profilePictureForm" action="/StudentPlanning/updateProfilePicture" method="post" enctype="multipart/form-data" data-nav-after-submit="profileLink">
                    <input type="file" class="hidden" id="foto" name="profile_picture" accept="image/*" onchange="document.getElementById('profilePictureForm').submit();">
                    <button type="button" class="btn-rm-outline" onclick="document.getElementById('foto').click();">
                        <i class="bi bi-camera"></i> Ganti Foto Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Profile Details Form -->
    <div class="col-12 col-lg-8">
        <div class="rm-card">
            <div class="rm-card-body p-4">
                <h5 class="fw-bold mb-3 pb-2" style="border-bottom: 1px solid var(--rm-border);">Informasi Akun &amp; Akademik</h5>
                <form action="/StudentPlanning/updateProfile" method="post" data-nav-after-submit="profileLink">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="rm-form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="nama" class="form-control rm-input" value="<?= esc($pNama) ?>" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="username" class="rm-form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control rm-input" value="<?= esc($pUsername) ?>" placeholder="Username Anda">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="rm-form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control rm-input" value="<?= esc($pEmail) ?>" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="profilePassword" class="rm-form-label">Password Baru (Opsional)</label>
                            <div class="rm-auth-input-wrap">
                                <input type="password" id="profilePassword" name="password" class="form-control rm-input" style="padding-left: 0.9rem !important; padding-right: 2.75rem;" value="" placeholder="Kosongkan jika tidak ingin mengubah" autocomplete="new-password">
                                <button type="button" class="rm-pwd-toggle" id="toggleProfilePassword" aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="nim" class="rm-form-label">NIM</label>
                            <input type="text" id="nim" name="nim" class="form-control rm-input" value="<?= esc($pNim) ?>" placeholder="Nomor Induk Mahasiswa">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="semester" class="rm-form-label">Semester</label>
                            <input type="text" id="semester" name="semester" class="form-control rm-input" value="<?= esc($pSemester) ?>" placeholder="Contoh: 4">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="prodi" class="rm-form-label">Program Studi</label>
                            <input type="text" id="prodi" name="prodi" class="form-control rm-input" value="<?= esc($pProdi) ?>" placeholder="Contoh: Teknik Informatika">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="instansi" class="rm-form-label">Instansi / Universitas</label>
                            <input type="text" id="instansi" name="instansi" class="form-control rm-input" value="<?= esc($pInstansi) ?>" placeholder="Nama kampus Anda">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
                        <button type="submit" class="btn-rm-primary px-4">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('toggleProfilePassword')?.addEventListener('click', function () {
        const input = document.getElementById('profilePassword');
        const icon = this.querySelector('i');
        if (!input || !icon) return;
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
