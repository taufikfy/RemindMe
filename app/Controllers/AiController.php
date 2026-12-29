<?php

namespace App\Controllers;

use App\Libraries\GeminiService;
use App\Models\BelajarModel;
use App\Models\CatatanMatkulModel;
use App\Models\JadwalMatkulsModel;
use App\Models\JadwalUjianModel;
use App\Models\KalenderModel;
use App\Models\MateriModel;
use App\Models\MatkulModel;
use App\Models\MeetingModel;
use App\Models\TodolistgroupModel;
use App\Models\TodolistuserModel;
use App\Models\TugasModel;
use Throwable;

class AiController extends BaseController
{
    private function requireUserId(): ?int
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return null;
        }
        return (int) $session->get('id_user');
    }

    private function unauthorized()
    {
        return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan login terlebih dahulu.']);
    }

    /**
     * Feature 4: AI Natural Language Quick-Add
     * Extracts Tugas, Meeting, Belajar, To-Do, or Kalender entries from a free-form Indonesian sentence and saves them.
     */
    public function quickAdd()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $prompt = trim((string) ($payload['prompt'] ?? ''));
        if ($prompt === '') {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Masukkan instruksi terlebih dahulu.']);
        }

        try {
            $gemini = new GeminiService();
            $today = date('Y-m-d');
            $dayName = date('l');

            $matkulModel = new MatkulModel();
            $matkuls = $matkulModel->where('id_user', $userId)->findAll();
            $matkulList = array_map(static fn ($m) => ['id' => (int) $m['id_matkul'], 'nama' => $m['matkul']], $matkuls);

            $schema = [
                'type' => 'object',
                'properties' => [
                    'reply' => ['type' => 'string', 'description' => 'Konfirmasi singkat dalam Bahasa Indonesia.'],
                    'items' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'kind'        => ['type' => 'string', 'enum' => ['tugas', 'meeting', 'belajar', 'todolist', 'kalender']],
                                'title'       => ['type' => 'string'],
                                'description' => ['type' => 'string'],
                                'date'        => ['type' => 'string', 'description' => 'YYYY-MM-DD'],
                                'time'        => ['type' => 'string', 'description' => 'HH:MM (24-jam)'],
                                'priority'    => ['type' => 'boolean'],
                                'id_matkul'   => ['type' => 'integer'],
                            ],
                            'required' => ['kind', 'title'],
                        ],
                    ],
                ],
                'required' => ['reply', 'items'],
            ];

            $sys = "Kamu adalah asisten Student Planner RemindMe. Hari ini tanggal {$today} ({$dayName}). "
                 . "Ekstrak semua agenda dari kalimat user ke dalam array items terstruktur. "
                 . "Gunakan format tanggal YYYY-MM-DD dan jam HH:MM (24 jam). Jika jam tidak disebut, gunakan '09:00' untuk meeting/belajar atau '23:59' untuk tugas. "
                 . "Daftar mata kuliah user: " . json_encode($matkulList) . ". Cocokkan id_matkul jika relevan, atau 1 jika tidak ada.";

            $result = $gemini->generateJson($prompt, $schema, $sys, 0.1);
            $items = $result['items'] ?? [];

            $saved = [];
            $tugasModel    = new TugasModel();
            $meetingModel  = new MeetingModel();
            $belajarModel  = new BelajarModel();
            $todoModel     = new TodolistuserModel();
            $kalenderModel = new KalenderModel();

            foreach ($items as $item) {
                $kind  = $item['kind'] ?? 'todolist';
                $title = trim((string) ($item['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $desc = trim((string) ($item['description'] ?? $title));
                $date = !empty($item['date']) ? $item['date'] : $today;
                $time = !empty($item['time']) ? $item['time'] : ($kind === 'tugas' ? '23:59' : '09:00');
                $prio = !empty($item['priority']) ? 1 : 0;
                $idMatkul = !empty($item['id_matkul']) ? (int) $item['id_matkul'] : (!empty($matkulList) ? $matkulList[0]['id'] : 1);

                switch ($kind) {
                    case 'tugas':
                        $tugasModel->save([
                            'namatugas' => mb_substr($title, 0, 30),
                            'deskripsi' => mb_substr($desc, 0, 255),
                            'deadline'  => $date,
                            'jam'       => $time,
                            'file'      => '',
                            'id_matkul' => $idMatkul,
                            'id_user'   => $userId,
                        ]);
                        $saved[] = ['kind' => 'Tugas', 'label' => "{$title} (Deadline {$date} {$time})"];
                        break;

                    case 'meeting':
                        $meetingModel->save([
                            'date'     => $date,
                            'time'     => $time,
                            'activity' => mb_substr($title, 0, 100),
                            'notes'    => mb_substr($desc, 0, 255),
                            'id_user'  => $userId,
                        ]);
                        $saved[] = ['kind' => 'Meeting', 'label' => "{$title} ({$date} {$time})"];
                        break;

                    case 'belajar':
                        $belajarModel->save([
                            'date'     => $date,
                            'time'     => $time,
                            'activity' => mb_substr($title, 0, 100),
                            'notes'    => mb_substr($desc, 0, 255),
                            'id_user'  => $userId,
                        ]);
                        $saved[] = ['kind' => 'Jadwal Belajar', 'label' => "{$title} ({$date} {$time})"];
                        break;

                    case 'kalender':
                        $existing = $kalenderModel->where('id_user', $userId)->where('tanggal', $date)->first();
                        if ($existing) {
                            $combined = trim($existing['catatan'] . "\n• " . $title);
                            $kalenderModel->update($existing['id_kalender'], ['catatan' => $combined]);
                        } else {
                            $kalenderModel->save([
                                'id_user' => $userId,
                                'tanggal' => $date,
                                'catatan' => $title . ($desc !== $title ? " — {$desc}" : ''),
                            ]);
                        }
                        $saved[] = ['kind' => 'Kalender', 'label' => "{$title} ({$date})"];
                        break;

                    default:
                        $todoModel->save([
                            'catatan'    => $title,
                            'keterangan' => mb_substr($desc, 0, 255),
                            'priority'   => $prio,
                            'selesai'    => 0,
                            'id_user'    => $userId,
                        ]);
                        $saved[] = ['kind' => 'To-Do List', 'label' => $title . ($prio ? ' ★ Priority' : '')];
                        break;
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'reply'   => $result['reply'] ?? 'Berhasil menambahkan agenda.',
                'saved'   => $saved,
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Feature 2A: AI Smart Study Planner — analyzes schedule, exams & tasks to recommend study sessions.
     */
    public function studyPlan()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        try {
            $gemini = new GeminiService();
            $today = date('Y-m-d');
            $dayName = date('l');

            $jadwal = (new JadwalMatkulsModel())->where('id_user', $userId)->findAll();
            $ujian  = (new JadwalUjianModel())->where('id_user', $userId)->findAll();
            $tugas  = (new TugasModel())->where('id_user', $userId)->findAll();
            $matkul = (new MatkulModel())->where('id_user', $userId)->findAll();

            $payload = $this->request->getJSON(true) ?? [];
            $focusNote = trim((string) ($payload['focus'] ?? ''));

            $context = json_encode([
                'today'         => "{$today} ({$dayName})",
                'jadwal_kuliah' => $jadwal,
                'jadwal_ujian'  => $ujian,
                'tugas_aktif'   => $tugas,
                'mata_kuliah'   => array_column($matkul, 'matkul'),
                'preferensi'    => $focusNote,
            ], JSON_UNESCAPED_UNICODE);

            $schema = [
                'type' => 'object',
                'properties' => [
                    'strategy' => ['type' => 'string', 'description' => 'Penjelasan singkat strategi belajar dalam Bahasa Indonesia.'],
                    'sessions' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'date'     => ['type' => 'string', 'description' => 'YYYY-MM-DD (mulai hari ini sampai 7 hari ke depan)'],
                                'time'     => ['type' => 'string', 'description' => 'HH:MM'],
                                'activity' => ['type' => 'string', 'description' => 'Judul sesi belajar yang spesifik'],
                                'notes'    => ['type' => 'string', 'description' => 'Target materi atau metode belajar'],
                            ],
                            'required' => ['date', 'time', 'activity', 'notes'],
                        ],
                    ],
                ],
                'required' => ['strategy', 'sessions'],
            ];

            $sys = 'Kamu adalah mentor akademik mahasiswa. Susun 4 sampai 6 sesi jadwal belajar mandiri yang realistis dalam 7 hari ke depan, '
                 . 'menghindari bentrok dengan jadwal kuliah, memprioritaskan ujian & deadline tugas terdekat. Gunakan Bahasa Indonesia yang jelas.';

            $res = $gemini->generateJson("Berikut data akademik mahasiswa:\n" . $context, $schema, $sys, 0.35);

            return $this->response->setJSON([
                'success'  => true,
                'strategy' => $res['strategy'] ?? '',
                'sessions' => $res['sessions'] ?? [],
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Feature 2B: Apply selected AI study sessions directly into `belajar`.
     */
    public function applyStudyPlan()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $sessions = $payload['sessions'] ?? [];
        if (!is_array($sessions) || empty($sessions)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Tidak ada sesi belajar yang dipilih.']);
        }

        $belajarModel = new BelajarModel();
        $count = 0;
        foreach ($sessions as $s) {
            if (empty($s['activity'])) {
                continue;
            }
            $belajarModel->save([
                'date'     => $s['date'] ?? date('Y-m-d'),
                'time'     => $s['time'] ?? '19:00',
                'activity' => mb_substr(trim((string) $s['activity']), 0, 100),
                'notes'    => mb_substr(trim((string) ($s['notes'] ?? '')), 0, 255),
                'id_user'  => $userId,
            ]);
            $count++;
        }

        return $this->response->setJSON(['success' => true, 'count' => $count]);
    }

    /**
     * Feature 3A: AI Task Breakdown & Auto-Priority from a Tugas record.
     */
    public function breakdownTugas()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $idTugas = (int) ($payload['id_tugas'] ?? 0);

        $tugas = (new TugasModel())->where('id_tugas', $idTugas)->where('id_user', $userId)->first();
        if (!$tugas) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Tugas tidak ditemukan.']);
        }

        try {
            $gemini = new GeminiService();
            $schema = [
                'type' => 'object',
                'properties' => [
                    'tips'  => ['type' => 'string', 'description' => 'Saran singkat pengerjaan tugas.'],
                    'todos' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'catatan'    => ['type' => 'string', 'description' => 'Judul langkah sub-task singkat'],
                                'keterangan' => ['type' => 'string', 'description' => 'Detail langkah & estimasi waktu'],
                                'priority'   => ['type' => 'boolean', 'description' => 'Tandai true untuk 1-2 langkah paling krusial'],
                            ],
                            'required' => ['catatan', 'keterangan', 'priority'],
                        ],
                    ],
                ],
                'required' => ['tips', 'todos'],
            ];

            $prompt = "Pecah tugas kuliah berikut menjadi 3 hingga 5 sub-task To-Do List yang konkret dan berurutan dalam Bahasa Indonesia:\n"
                    . "Nama Tugas: {$tugas['namatugas']}\n"
                    . "Deskripsi: {$tugas['deskripsi']}\n"
                    . "Deadline: {$tugas['deadline']} pukul {$tugas['jam']}";

            $res = $gemini->generateJson($prompt, $schema, 'Kamu adalah asisten produktivitas mahasiswa.', 0.3);

            return $this->response->setJSON([
                'success' => true,
                'tugas'   => $tugas['namatugas'],
                'tips'    => $res['tips'] ?? '',
                'todos'   => $res['todos'] ?? [],
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Feature 3B: Bulk save AI breakdown sub-tasks into personal `todolistusers`.
     */
    public function applyTodos()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $todos = $payload['todos'] ?? [];
        if (!is_array($todos) || empty($todos)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Tidak ada sub-task yang dipilih.']);
        }

        $model = new TodolistuserModel();
        $count = 0;
        foreach ($todos as $t) {
            if (empty($t['catatan'])) {
                continue;
            }
            $model->save([
                'catatan'    => trim((string) $t['catatan']),
                'keterangan' => mb_substr(trim((string) ($t['keterangan'] ?? '')), 0, 255),
                'priority'   => !empty($t['priority']) ? 1 : 0,
                'selesai'    => 0,
                'id_user'    => $userId,
            ]);
            $count++;
        }

        return $this->response->setJSON(['success' => true, 'count' => $count]);
    }

    /**
     * Feature 1A: AI Summarize a PDF Materi file (inline base64 document to Gemini).
     */
    public function summarizeMateri()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $idMateri = (int) ($payload['id_materi'] ?? 0);

        $materi = (new MateriModel())->where('id_materi', $idMateri)->where('id_user', $userId)->first();
        if (!$materi) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Materi tidak ditemukan.']);
        }

        $filePath = FCPATH . 'assets/materi/' . $materi['materi'];
        if (!is_file($filePath)) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'File PDF tidak ditemukan di server.']);
        }
        if (filesize($filePath) > 12 * 1024 * 1024) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ukuran file PDF terlalu besar untuk diringkas langsung (maks. 12 MB).']);
        }

        try {
            $gemini = new GeminiService();
            $pdfBase64 = base64_encode((string) file_get_contents($filePath));

            $summary = $gemini->generateText([
                [
                    'type'      => 'document',
                    'data'      => $pdfBase64,
                    'mime_type' => 'application/pdf',
                ],
                [
                    'type' => 'text',
                    'text' => 'Ringkas materi kuliah PDF ini dalam Bahasa Indonesia yang rapi dan mudah dipelajari. '
                            . 'Sertakan: (1) Ringkasan Singkat, (2) Poin-Poin Penting / Konsep Kunci, dan (3) Tips Fokus untuk Ujian. Gunakan format poin-poin bersih tanpa markdown rumit.',
                ],
            ], 'Kamu adalah asisten dosen yang membantu mahasiswa memahami materi kuliah.', 0.3);

            return $this->response->setJSON([
                'success'   => true,
                'filename'  => $materi['materi'],
                'id_matkul' => (int) $materi['id_matkul'],
                'summary'   => $summary,
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Save AI-generated summary directly into `catatanmatkuls`.
     */
    public function saveSummaryToCatatan()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $idMatkul = (int) ($payload['id_matkul'] ?? 0);
        $catatan = trim((string) ($payload['catatan'] ?? ''));

        if ($idMatkul <= 0 || $catatan === '') {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Data catatan tidak lengkap.']);
        }

        $matkul = (new MatkulModel())->where('id_matkul', $idMatkul)->where('id_user', $userId)->first();
        if (!$matkul) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Mata kuliah tidak ditemukan.']);
        }

        (new CatatanMatkulModel())->save([
            'catatan'   => $catatan,
            'id_matkul' => $idMatkul,
            'id_user'   => $userId,
        ]);

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Feature 1B: AI Interactive Quiz Generator from either a PDF Materi or Catatan of a Mata Kuliah.
     */
    public function generateQuiz()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload  = $this->request->getJSON(true) ?? [];
        $idMateri = (int) ($payload['id_materi'] ?? 0);
        $idMatkul = (int) ($payload['id_matkul'] ?? 0);

        $schema = [
            'type' => 'object',
            'properties' => [
                'topic'     => ['type' => 'string'],
                'questions' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'question'     => ['type' => 'string'],
                            'options'      => ['type' => 'array', 'items' => ['type' => 'string']],
                            'answer_index' => ['type' => 'integer', 'description' => 'Index 0-3 jawaban benar pada array options'],
                            'explanation'  => ['type' => 'string', 'description' => 'Penjelasan singkat kenapa jawaban tersebut benar'],
                        ],
                        'required' => ['question', 'options', 'answer_index', 'explanation'],
                    ],
                ],
            ],
            'required' => ['topic', 'questions'],
        ];

        try {
            $gemini = new GeminiService();

            if ($idMateri > 0) {
                $materi = (new MateriModel())->where('id_materi', $idMateri)->where('id_user', $userId)->first();
                if (!$materi) {
                    return $this->response->setStatusCode(404)->setJSON(['error' => 'Materi tidak ditemukan.']);
                }
                $filePath = FCPATH . 'assets/materi/' . $materi['materi'];
                if (!is_file($filePath)) {
                    return $this->response->setStatusCode(404)->setJSON(['error' => 'File PDF tidak ditemukan.']);
                }

                $input = [
                    [
                        'type'      => 'document',
                        'data'      => base64_encode((string) file_get_contents($filePath)),
                        'mime_type' => 'application/pdf',
                    ],
                    [
                        'type' => 'text',
                        'text' => 'Buat 5 soal latihan pilihan ganda (masing-masing tepat 4 pilihan jawaban) dalam Bahasa Indonesia berdasarkan dokumen materi PDF ini untuk persiapan ujian.',
                    ],
                ];
            } else {
                $matkul = (new MatkulModel())->where('id_matkul', $idMatkul)->where('id_user', $userId)->first();
                if (!$matkul) {
                    return $this->response->setStatusCode(404)->setJSON(['error' => 'Mata kuliah tidak ditemukan.']);
                }
                $catatans = (new CatatanMatkulModel())->where('id_matkul', $idMatkul)->where('id_user', $userId)->findAll();
                $notesText = implode("\n---\n", array_column($catatans, 'catatan'));
                if (trim($notesText) === '') {
                    return $this->response->setStatusCode(400)->setJSON(['error' => 'Tambahkan catatan kuliah terlebih dahulu agar AI bisa membuat kuis.']);
                }

                $input = "Mata Kuliah: {$matkul['matkul']}\nCatatan Kuliah:\n{$notesText}\n\n"
                       . "Buat 5 soal latihan pilihan ganda (masing-masing tepat 4 pilihan jawaban) dalam Bahasa Indonesia berdasarkan catatan di atas.";
            }

            $res = $gemini->generateJson($input, $schema, 'Kamu adalah dosen pembuat soal latihan ujian mahasiswa.', 0.35);

            return $this->response->setJSON([
                'success'   => true,
                'topic'     => $res['topic'] ?? 'Latihan Kuis',
                'questions' => $res['questions'] ?? [],
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Feature 5A: AI Meeting Notes Summarizer & Action Item Extractor.
     */
    public function meetingSummary()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $rawNotes = trim((string) ($payload['notes'] ?? ''));
        $idMeeting = (int) ($payload['id_meeting'] ?? 0);

        if ($rawNotes === '' && $idMeeting > 0) {
            $m = (new MeetingModel())->where('id_meeting', $idMeeting)->where('id_user', $userId)->first();
            if ($m) {
                $rawNotes = "Agenda: {$m['activity']} ({$m['date']} {$m['time']})\nCatatan: {$m['notes']}";
            }
        }

        if ($rawNotes === '') {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Masukkan catatan atau notulensi rapat terlebih dahulu.']);
        }

        try {
            $gemini = new GeminiService();
            $schema = [
                'type' => 'object',
                'properties' => [
                    'summary'      => ['type' => 'string', 'description' => 'Ringkasan rapi hasil rapat dalam Bahasa Indonesia.'],
                    'action_items' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'catatan'    => ['type' => 'string', 'description' => 'Judul tugas/tindak lanjut tim'],
                                'keterangan' => ['type' => 'string', 'description' => 'Detail tugas atau PIC jika ada'],
                                'priority'   => ['type' => 'boolean'],
                            ],
                            'required' => ['catatan', 'keterangan', 'priority'],
                        ],
                    ],
                ],
                'required' => ['summary', 'action_items'],
            ];

            $res = $gemini->generateJson(
                "Rapikan ringkasan rapat berikut dan ekstrak daftar action items untuk tim:\n\n" . $rawNotes,
                $schema,
                'Kamu adalah notulis rapat proyek mahasiswa yang rapi dan terstruktur.',
                0.25
            );

            return $this->response->setJSON([
                'success'      => true,
                'summary'      => $res['summary'] ?? '',
                'action_items' => $res['action_items'] ?? [],
            ]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Feature 5B: Save AI meeting action items into `todolistgroup`.
     */
    public function applyGroupTodos()
    {
        $userId = $this->requireUserId();
        if ($userId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? [];
        $items = $payload['action_items'] ?? [];
        if (!is_array($items) || empty($items)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Tidak ada action item yang dipilih.']);
        }

        $model = new TodolistgroupModel();
        $count = 0;
        foreach ($items as $it) {
            if (empty($it['catatan'])) {
                continue;
            }
            $model->save([
                'catatan'    => trim((string) $it['catatan']),
                'keterangan' => mb_substr(trim((string) ($it['keterangan'] ?? '')), 0, 255),
                'priority'   => !empty($it['priority']) ? 1 : 0,
                'selesai'    => 0,
                'id_user'    => $userId,
            ]);
            $count++;
        }

        return $this->response->setJSON(['success' => true, 'count' => $count]);
    }
}
