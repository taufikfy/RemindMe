<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="managementLink">
                <i class="bi bi-arrow-left"></i> Kembali ke M&amp;M
            </button>
        </div>
        <h2 class="rm-page-heading"><i class="bi bi-book text-primary"></i> Mata Kuliah</h2>
        <p class="rm-page-subtitle">Kelola daftar mata kuliah, arsip materi PDF, dan catatan kuliah Anda.</p>
    </div>
    <button type="button" class="btn-rm-primary" data-nav="inputMataKuliahLink">
        <i class="bi bi-plus-lg"></i> Tambah Mata Kuliah
    </button>
</div>

<?php if (!empty($matkuls)): ?>
    <div class="rm-filter-bar">
        <div class="rm-search-wrap">
            <i class="bi bi-search"></i>
            <input type="search" id="matkulSearchInput" class="form-control rm-input" placeholder="Cari mata kuliah atau semester...">
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
        <?php foreach ($matkuls as $matkul): ?>
            <?php
                $isCustomImg = !empty($matkul['gambar']) && $matkul['gambar'] !== 'kelas.svg';
                $imgSrc = $isCustomImg ? base_url('uploads/' . $matkul['gambar']) : base_url('assets/images/kelas.svg');
                $matkulSearch = strtolower(($matkul['matkul'] ?? '') . ' semester ' . ($matkul['semester'] ?? ''));
            ?>
            <div class="col matkul-filter-item" data-search="<?= esc($matkulSearch) ?>">
                <div class="rm-course-card">
                    <div class="rm-course-thumb detailMataKuliahLink" data-id-matkul="<?= esc($matkul['id_matkul']) ?>" data-matkul-name="<?= esc($matkul['matkul']) ?>" role="button" tabindex="0">
                        <img src="<?= $imgSrc ?>" alt="<?= esc($matkul['matkul']) ?>" class="<?= $isCustomImg ? '' : 'is-default' ?>">
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                        <div>
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                <h5 class="fw-bold mb-0" style="color: var(--rm-text); font-size: 1.05rem;">
                                    <?= esc($matkul['matkul']) ?>
                                </h5>
                                <span class="rm-badge rm-badge-green flex-shrink-0">Sem <?= esc($matkul['semester']) ?></span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-3" style="border-top: 1px solid var(--rm-border);">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn-rm-outline py-1 px-2 detailMataKuliahLink" style="font-size: 0.82rem;" data-id-matkul="<?= esc($matkul['id_matkul']) ?>" data-matkul-name="<?= esc($matkul['matkul']) ?>">
                                    <i class="bi bi-folder2-open"></i> Materi
                                </button>
                                <button type="button" class="btn-rm-outline py-1 px-2 catatanLink" style="font-size: 0.82rem;" data-id-matkul="<?= esc($matkul['id_matkul']) ?>" data-matkul-name="<?= esc($matkul['matkul']) ?>">
                                    <i class="bi bi-journal-text"></i> Catatan
                                </button>
                            </div>
                            <form action="/StudentPlanning/delete_matkul" method="post" class="d-inline" data-nav-after-submit="mataKuliahLink" data-confirm="Apakah Anda yakin ingin menghapus mata kuliah ini?">
                                <input type="hidden" name="id_matkul" value="<?= esc($matkul['id_matkul']) ?>">
                                <button type="submit" class="btn-rm-icon danger" title="Hapus mata kuliah" aria-label="Hapus mata kuliah">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="rm-empty-state">
        <div class="rm-empty-icon"><i class="bi bi-book"></i></div>
        <div class="rm-empty-title">Belum ada Mata Kuliah</div>
        <p class="rm-empty-text">Tambahkan mata kuliah yang sedang Anda ambil untuk menyimpan materi PDF dan catatan kuliah.</p>
        <button type="button" class="btn-rm-primary" data-nav="inputMataKuliahLink">
            <i class="bi bi-plus-lg"></i> Tambah Mata Kuliah
        </button>
    </div>
<?php endif; ?>

<script>
    (function () {
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function displayMatkulDetails(data) {
            const materiContent = document.getElementById('materiContent');
            const titleEl = document.getElementById('detailMatkulTitle');
            if (titleEl && data.matkul && data.matkul.matkul) {
                titleEl.textContent = data.matkul.matkul;
            }
            if (!materiContent) return;

            materiContent.innerHTML = '';
            if (data.materis && data.materis.length > 0) {
                data.materis.forEach(materi => {
                    const safeName = escapeHtml(materi.materi);
                    const fileUrl = `<?= base_url('assets/materi/') ?>${encodeURIComponent(materi.materi)}`;
                    const row = `
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 rounded-3 mb-2" style="background: var(--rm-surface-muted); border: 1px solid var(--rm-border);">
                            <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                                <span class="rm-stat-icon green" style="width:40px;height:40px;font-size:1.1rem;"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                                <span class="fw-semibold text-truncate" style="color: var(--rm-text);">${safeName}</span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                <button type="button" class="btn-rm-ai py-1 px-2 aiSummarizeMateriBtn" style="font-size: 0.78rem;" data-id-materi="${escapeHtml(materi.id_materi)}" data-filename="${safeName}">
                                    <i class="bi bi-stars"></i> Ringkas AI
                                </button>
                                <button type="button" class="btn-rm-outline py-1 px-2 aiQuizMateriBtn" style="font-size: 0.78rem;" data-id-materi="${escapeHtml(materi.id_materi)}">
                                    <i class="bi bi-patch-question"></i> Kuis AI
                                </button>
                                <a href="${fileUrl}" download class="btn-rm-outline py-1 px-2" style="font-size: 0.78rem;">
                                    <i class="bi bi-download"></i> Unduh
                                </a>
                            </div>
                        </div>
                    `;
                    materiContent.insertAdjacentHTML('beforeend', row);
                });
            } else {
                materiContent.innerHTML = `
                    <div class="text-center py-4" style="color: var(--rm-text-muted);">
                        <i class="bi bi-folder-x fs-2 d-block mb-2 text-primary"></i>
                        <div class="fw-semibold">Belum ada materi untuk mata kuliah ini.</div>
                        <div class="small">Klik tombol <strong>Upload Materi</strong> untuk menambahkan file PDF.</div>
                    </div>
                `;
            }
        }

        function displayCatatan(catatans) {
            const tbody = document.getElementById('catatanTableBody');
            if (!tbody) return;
            tbody.innerHTML = '';

            if (catatans && catatans.length > 0) {
                catatans.forEach(catatan => {
                    const row = `
                        <tr>
                            <td style="white-space: pre-wrap;">${escapeHtml(catatan.catatan)}</td>
                            <td class="text-end" style="width: 120px;">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn-rm-icon editCatatanBtn" data-id="${escapeHtml(catatan.id_catatan)}" title="Edit catatan" aria-label="Edit catatan">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('StudentPlanning/delete_catatan') ?>" method="post" class="d-inline" data-nav-after-submit="catatanLink" data-confirm="Apakah Anda yakin ingin menghapus catatan ini?">
                                        <input type="hidden" name="id_catatan" value="${escapeHtml(catatan.id_catatan)}">
                                        <button type="submit" class="btn-rm-icon danger" title="Hapus catatan" aria-label="Hapus catatan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', row);
                });
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="2" class="text-center py-4" style="color: var(--rm-text-muted);">
                            Belum ada catatan untuk mata kuliah ini.
                        </td>
                    </tr>
                `;
            }
        }

        function loadMatkulDetails(idMatkul) {
            fetch(`/StudentPlanning/getMatkulDetails/${idMatkul}`)
                .then(response => response.json())
                .then(data => displayMatkulDetails(data))
                .catch(error => console.error('Error fetching matkul details:', error));
        }

        function loadCatatanByMatkul(idMatkul) {
            fetch(`/StudentPlanning/get_catatan_by_matkul/${idMatkul}`)
                .then(response => response.json())
                .then(data => displayCatatan(data.catatans || []))
                .catch(error => console.error('Error fetching catatan:', error));
        }

        window.resetMateri = function () {
            const idMatkul = localStorage.getItem('matkul_id');
            if (!idMatkul) return;
            const doReset = function () {
                fetch(`/StudentPlanning/resetMateri/${idMatkul}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' }
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        loadMatkulDetails(idMatkul);
                        if (typeof window.showToast === 'function') window.showToast('Semua materi berhasil dihapus.', 'success');
                    }
                })
                .catch(error => console.error('Error resetting materi:', error));
            };
            if (typeof window.openConfirmModal === 'function') {
                window.openConfirmModal('Hapus semua materi untuk mata kuliah ini?', doReset);
            } else if (confirm('Hapus semua materi untuk mata kuliah ini?')) {
                doReset();
            }
        };

        window.renderInteractiveQuiz = function (topic, questions) {
            if (!questions || !questions.length) {
                window.openAiModal('AI Kuis Latihan', '<p class="text-muted mb-0">Tidak ada soal yang dihasilkan.</p>');
                return;
            }
            let score = 0;
            let answered = 0;
            const total = questions.length;
            const letters = ['A', 'B', 'C', 'D'];

            const cards = questions.map((q, qi) => {
                const opts = (q.options || []).map((opt, oi) => `
                    <button type="button" class="rm-quiz-opt mb-2" data-qi="${qi}" data-oi="${oi}">
                        <strong>${letters[oi] || oi + 1}.</strong> ${escapeHtml(opt)}
                    </button>
                `).join('');
                return `
                    <div class="rm-quiz-card" id="quizCard_${qi}">
                        <div class="fw-bold mb-2 small">${qi + 1}. ${escapeHtml(q.question)}</div>
                        <div class="d-flex flex-column">${opts}</div>
                        <div class="small mt-2 d-none" id="quizExp_${qi}" style="color: var(--rm-text-secondary);"></div>
                    </div>
                `;
            }).join('');

            const html = `
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="rm-badge rm-badge-green"><i class="bi bi-mortarboard"></i> ${escapeHtml(topic)}</span>
                    <span class="rm-badge rm-badge-teal" id="quizScoreBadge">Skor: 0 / ${total}</span>
                </div>
                ${cards}
            `;
            window.openAiModal('AI Latihan Kuis', html, '<button type="button" class="btn-rm-outline" data-bs-dismiss="modal">Tutup</button>');

            document.querySelectorAll('#rmAiModalBody .rm-quiz-opt').forEach(btn => {
                btn.addEventListener('click', function () {
                    const qi = Number(this.dataset.qi);
                    const oi = Number(this.dataset.oi);
                    const q = questions[qi];
                    const card = document.getElementById(`quizCard_${qi}`);
                    if (!card || card.dataset.done === '1') return;
                    card.dataset.done = '1';
                    answered++;

                    const correctIdx = Number(q.answer_index);
                    card.querySelectorAll('.rm-quiz-opt').forEach(b => {
                        b.disabled = true;
                        const idx = Number(b.dataset.oi);
                        if (idx === correctIdx) b.classList.add('is-correct');
                        else if (idx === oi) b.classList.add('is-wrong');
                    });

                    if (oi === correctIdx) score++;
                    const scoreEl = document.getElementById('quizScoreBadge');
                    if (scoreEl) scoreEl.textContent = `Skor: ${score} / ${total}`;

                    const expEl = document.getElementById(`quizExp_${qi}`);
                    if (expEl) {
                        expEl.innerHTML = `<i class="bi bi-info-circle me-1 text-primary"></i><strong>Pembahasan:</strong> ${escapeHtml(q.explanation || '')}`;
                        expEl.classList.remove('d-none');
                    }
                });
            });
        };

        document.addEventListener('DOMContentLoaded', function () {
            // Delegated AI PDF Summarize & Quiz clicks
            document.addEventListener('click', async function (e) {
                const sumBtn = e.target.closest('.aiSummarizeMateriBtn');
                if (sumBtn) {
                    const idMateri = Number(sumBtn.dataset.idMateri);
                    const filename = sumBtn.dataset.filename || 'Materi PDF';
                    window.openAiModal('AI Ringkasan Materi PDF', window.aiLoadingHtml(`Membaca & meringkas ${escapeHtml(filename)}...`));
                    try {
                        const res = await fetch('/StudentPlanning/ai/summarize_materi', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id_materi: idMateri })
                        });
                        const data = await res.json();
                        if (!res.ok || data.error) throw new Error(data.error || 'Gagal meringkas PDF.');

                        const bodyHtml = `
                            <div class="mb-2"><span class="rm-badge rm-badge-green"><i class="bi bi-file-earmark-pdf"></i> ${escapeHtml(data.filename)}</span></div>
                            <textarea id="aiSummaryTextarea" class="form-control rm-input" rows="12" style="white-space: pre-wrap;">${escapeHtml(data.summary)}</textarea>
                            <div class="form-text">Anda bisa menyunting ringkasan sebelum menyimpannya ke Catatan Mata Kuliah.</div>
                        `;
                        const footerHtml = `
                            <button type="button" class="btn-rm-outline" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn-rm-primary" id="saveAiSummaryBtn"><i class="bi bi-journal-plus"></i> Simpan ke Catatan Matkul</button>
                        `;
                        window.openAiModal('AI Ringkasan Materi PDF', bodyHtml, footerHtml);

                        document.getElementById('saveAiSummaryBtn')?.addEventListener('click', async function () {
                            const text = document.getElementById('aiSummaryTextarea')?.value || '';
                            this.disabled = true;
                            const saveRes = await fetch('/StudentPlanning/ai/save_summary_to_catatan', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id_matkul: data.id_matkul, catatan: `[Ringkasan AI: ${data.filename}]\n${text}` })
                            });
                            const saveData = await saveRes.json();
                            if (saveData.success) {
                                window.hideAiModal?.();
                                window.showToast?.('Ringkasan berhasil disimpan ke Catatan Matkul!', 'success');
                                loadCatatanByMatkul(data.id_matkul);
                            }
                        });
                    } catch (err) {
                        window.openAiModal('AI Ringkasan Materi PDF', `<div class="alert alert-danger small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${escapeHtml(err.message)}</div>`);
                    }
                    return;
                }

                const quizBtn = e.target.closest('.aiQuizMateriBtn');
                if (quizBtn) {
                    const idMateri = Number(quizBtn.dataset.idMateri);
                    window.openAiModal('AI Latihan Kuis', window.aiLoadingHtml('Membuat 5 soal latihan pilihan ganda dari materi PDF...'));
                    try {
                        const res = await fetch('/StudentPlanning/ai/generate_quiz', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id_materi: idMateri })
                        });
                        const data = await res.json();
                        if (!res.ok || data.error) throw new Error(data.error || 'Gagal membuat kuis.');
                        window.renderInteractiveQuiz(data.topic, data.questions);
                    } catch (err) {
                        window.openAiModal('AI Latihan Kuis', `<div class="alert alert-danger small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${escapeHtml(err.message)}</div>`);
                    }
                }
            });

            document.getElementById('matkulSearchInput')?.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                document.querySelectorAll('.matkul-filter-item').forEach(el => {
                    el.classList.toggle('d-none', q !== '' && !(el.dataset.search || '').includes(q));
                });
            });
            const savedIdMatkul = localStorage.getItem('matkul_id');
            const savedMatkulName = localStorage.getItem('matkul_name');
            const matkulIdInput = document.getElementById('matkul_id');
            const catatanMatkulIdInput = document.getElementById('catatanIdMatkul');

            if (savedIdMatkul) {
                if (matkulIdInput) matkulIdInput.value = savedIdMatkul;
                if (catatanMatkulIdInput) catatanMatkulIdInput.value = savedIdMatkul;
                if (savedMatkulName) {
                    const detailTitle = document.getElementById('detailMatkulTitle');
                    const catatanTitle = document.getElementById('catatanMatkulTitle');
                    if (detailTitle) detailTitle.textContent = savedMatkulName;
                    if (catatanTitle) catatanTitle.textContent = savedMatkulName;
                }
                loadMatkulDetails(savedIdMatkul);
                loadCatatanByMatkul(savedIdMatkul);
            }

            document.getElementById('materiForm')?.addEventListener('submit', function () {
                const idMatkul = localStorage.getItem('matkul_id');
                if (idMatkul && matkulIdInput) {
                    matkulIdInput.value = idMatkul;
                }
            });

            document.querySelectorAll('.detailMataKuliahLink').forEach(el => {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    const idMatkul = this.getAttribute('data-id-matkul');
                    const name = this.getAttribute('data-matkul-name') || 'Mata Kuliah';
                    localStorage.setItem('matkul_id', idMatkul);
                    localStorage.setItem('matkul_name', name);
                    if (matkulIdInput) matkulIdInput.value = idMatkul;
                    const titleEl = document.getElementById('detailMatkulTitle');
                    if (titleEl) titleEl.textContent = name;
                    loadMatkulDetails(idMatkul);
                    window.navigateTo('detailMataKuliahLink');
                });
            });

            document.querySelectorAll('.catatanLink').forEach(el => {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    const idMatkul = this.getAttribute('data-id-matkul');
                    const name = this.getAttribute('data-matkul-name') || 'Mata Kuliah';
                    localStorage.setItem('matkul_id', idMatkul);
                    localStorage.setItem('matkul_name', name);
                    if (catatanMatkulIdInput) catatanMatkulIdInput.value = idMatkul;
                    const titleEl = document.getElementById('catatanMatkulTitle');
                    if (titleEl) titleEl.textContent = name;
                    loadCatatanByMatkul(idMatkul);
                    window.navigateTo('catatanLink');
                });
            });
        });
    })();
</script>
