<div class="rm-page-header">
    <div>
        <div class="mb-2">
            <button type="button" class="btn-rm-outline py-1 px-2" style="font-size: 0.8rem;" data-nav="mataKuliahLink">
                <i class="bi bi-arrow-left"></i> Kembali ke Mata Kuliah
            </button>
        </div>
        <h2 class="rm-page-heading">
            <i class="bi bi-journal-text text-primary"></i>
            <span>Catatan — <span id="catatanMatkulTitle">Mata Kuliah</span></span>
        </h2>
        <p class="rm-page-subtitle">Ringkasan dan catatan penting dari setiap pertemuan kuliah.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-rm-ai" id="aiQuizFromCatatanBtn">
            <i class="bi bi-stars"></i> Buat Kuis AI
        </button>
        <button type="button" class="btn-rm-primary" id="createCatatanBtn">
            <i class="bi bi-plus-lg"></i> Tambah Catatan
        </button>
    </div>
</div>

<div class="rm-table-card">
    <div class="table-responsive">
        <table class="rm-table">
            <thead>
                <tr>
                    <th scope="col">Isi Catatan</th>
                    <th scope="col" class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="catatanTableBody">
                <!-- Catatan dimuat secara dinamis -->
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        function resetCatatanForm() {
            const idCatatan = document.getElementById('id_catatan');
            const catatanInput = document.getElementById('catatanMatkul');
            const idMatkul = document.getElementById('catatanIdMatkul');
            if (idCatatan) idCatatan.value = '';
            if (catatanInput) catatanInput.value = '';
            if (idMatkul) idMatkul.value = localStorage.getItem('matkul_id') || '';
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('aiQuizFromCatatanBtn')?.addEventListener('click', async function () {
                const idMatkul = Number(localStorage.getItem('matkul_id') || 0);
                if (!idMatkul) {
                    window.showToast?.('Pilih mata kuliah terlebih dahulu.', 'error');
                    return;
                }
                window.openAiModal('AI Latihan Kuis', window.aiLoadingHtml('Membuat 5 soal latihan dari catatan mata kuliah...'));
                try {
                    const res = await fetch('/StudentPlanning/ai/generate_quiz', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id_matkul: idMatkul })
                    });
                    const data = await res.json();
                    if (!res.ok || data.error) throw new Error(data.error || 'Gagal membuat kuis.');
                    window.renderInteractiveQuiz?.(data.topic, data.questions);
                } catch (err) {
                    window.openAiModal('AI Latihan Kuis', `<div class="alert alert-danger small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${window.aiEscapeHtml(err.message)}</div>`);
                }
            });

            document.getElementById('createCatatanBtn')?.addEventListener('click', function () {
                const idMatkul = localStorage.getItem('matkul_id');
                if (!idMatkul) {
                    alert('Silakan pilih mata kuliah terlebih dahulu.');
                    window.navigateTo('mataKuliahLink');
                    return;
                }
                resetCatatanForm();
                document.getElementById('catatanForm').action = '/StudentPlanning/input_catatan';
                document.getElementById('formTitleCatatan').innerText = 'Tambah Catatan Kuliah';
                document.getElementById('submitButtonCatatan').innerText = 'Simpan Catatan';
                window.navigateTo('inputCatatanLink');
            });

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.editCatatanBtn');
                if (!btn) return;
                e.preventDefault();
                const idCatatan = btn.dataset.id;

                fetch(`/StudentPlanning/get_catatan/${idCatatan}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('id_catatan').value = data.id_catatan;
                        document.getElementById('catatanMatkul').value = data.catatan;
                        document.getElementById('catatanIdMatkul').value = localStorage.getItem('matkul_id') || data.id_matkul || '';
                        document.getElementById('catatanForm').action = '/StudentPlanning/update_catatan';
                        document.getElementById('formTitleCatatan').innerText = 'Edit Catatan Kuliah';
                        document.getElementById('submitButtonCatatan').innerText = 'Update Catatan';
                        window.navigateTo('inputCatatanLink');
                    })
                    .catch(error => console.error('Error fetching catatan:', error));
            });
        });
    })();
</script>
