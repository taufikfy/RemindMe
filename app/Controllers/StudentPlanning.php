<?php

namespace App\Controllers;

use App\Models\BelajarModel;
use App\Models\CatatanMatkulModel;
use App\Models\MatkulModel;
use App\Models\UserModel;
use App\Models\JadwalUjianModel;
use App\Models\JadwalMatkulsModel;
use App\Models\KalenderModel;
use App\Models\MateriModel;
use App\Models\MeetingModel;
use App\Models\ProjectModel;
use App\Models\TimelinetugasModel;
use App\Models\TodolistgroupModel;
use App\Models\TodolistuserModel;
use App\Models\TugasModel;

class StudentPlanning extends BaseController
{
    public function get_catatan_by_matkul($id_matkul)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $catatanModel = new CatatanMatkulModel();
        $catatans = $catatanModel->where('id_matkul', $id_matkul)
                                 ->where('id_user', $userId)
                                 ->findAll();

        return $this->response->setJSON(['catatans' => $catatans]);
    }

    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userModel = new UserModel();
        $userId = (int) $session->get('id_user');
        $data['user'] = $userModel->find($userId);

        if (!$data['user']) {
            $session->destroy();
            return redirect()->to('/');
        }

        $jadwalmatkulsModel = new JadwalMatkulsModel();
        $data['jadwalmatkuls'] = $jadwalmatkulsModel->where('id_user', $userId)->orderBy('hari', 'DESC')->findAll();

        $jadwalujianModel = new JadwalUjianModel();
        $data['jadwalujians'] = $jadwalujianModel->where('id_user', $userId)->orderBy('hari', 'DESC')->findAll();

        $tugasModel = new TugasModel();
        $data['tugass'] = $tugasModel->where('id_user', $userId)->orderBy('id_tugas', 'DESC')->findAll();

        $belajarModel = new BelajarModel();
        $data['belajar'] = $belajarModel->where('id_user', $userId)->orderBy('date', 'ASC')->findAll();

        $todolistuser = new TodolistuserModel();
        $data['todolistuser'] = $todolistuser->where('id_user', $userId)->findAll();
        $data['todolistuserPriority'] = $todolistuser->where('id_user', $userId)->where('priority', 1)->findAll();

        $matkulModel = new MatkulModel();
        $data['matkuls'] = $matkulModel->getMatkulsByUser($userId);
        $matkulMap = [];
        foreach ($data['matkuls'] as $m) {
            $matkulMap[(int) $m['id_matkul']] = $m['matkul'];
        }
        $data['matkulMap'] = $matkulMap;

        $timelinetugas = new TimelinetugasModel();
        $data['timelinetugas'] = $timelinetugas->where('id_user', $userId)->orderBy('deadline', 'ASC')->findAll();

        $calender = new KalenderModel();
        $data['calender'] = $calender->where('id_user', $userId)->findAll();

        $todolistgroup = new TodolistgroupModel();
        $data['todolistgroup'] = $todolistgroup->where('id_user', $userId)->findAll();
        $data['todolistgroupPriority'] = $todolistgroup->where('id_user', $userId)->where('priority', 1)->findAll();

        $projectModel = new ProjectModel();
        $data['projects'] = $projectModel->where('id_user', $userId)->orderBy('deadline', 'ASC')->findAll();

        $meetingModel = new MeetingModel();
        $data['meeting'] = $meetingModel->where('id_user', $userId)->orderBy('date', 'ASC')->findAll();

        // Build Upcoming Deadlines widget data (Tugas, Timeline, Project not done, Meeting)
        $upcoming = [];
        $todayTs = strtotime(date('Y-m-d'));

        foreach ($data['tugass'] as $item) {
            $ts = strtotime((string) ($item['deadline'] ?? ''));
            if ($ts !== false) {
                $upcoming[] = [
                    'title'    => $item['namatugas'],
                    'subtitle' => $matkulMap[(int) ($item['id_matkul'] ?? 0)] ?? 'Tugas Kuliah',
                    'date'     => date('Y-m-d', $ts),
                    'time'     => $item['jam'] ?? '',
                    'type'     => 'Tugas',
                    'nav'      => 'tugasLink',
                    'diffDays' => (int) round(($ts - $todayTs) / 86400),
                ];
            }
        }

        foreach ($data['timelinetugas'] as $item) {
            $ts = strtotime((string) ($item['deadline'] ?? ''));
            if ($ts !== false) {
                $upcoming[] = [
                    'title'    => $item['matkul'],
                    'subtitle' => $item['deskripsi'] ?? 'Timeline Tugas',
                    'date'     => date('Y-m-d', $ts),
                    'time'     => '',
                    'type'     => 'Timeline',
                    'nav'      => 'timeLineLink',
                    'diffDays' => (int) round(($ts - $todayTs) / 86400),
                ];
            }
        }

        foreach ($data['projects'] as $item) {
            if (($item['status'] ?? '') === 'done') {
                continue;
            }
            $ts = strtotime((string) ($item['deadline'] ?? ''));
            if ($ts !== false) {
                $upcoming[] = [
                    'title'    => $item['project'],
                    'subtitle' => 'Status: ' . ucwords(str_replace('_', ' ', (string) ($item['status'] ?? 'not_started'))),
                    'date'     => date('Y-m-d', $ts),
                    'time'     => '',
                    'type'     => 'Project',
                    'nav'      => 'projectLink',
                    'diffDays' => (int) round(($ts - $todayTs) / 86400),
                ];
            }
        }

        foreach ($data['meeting'] as $item) {
            $ts = strtotime((string) ($item['date'] ?? ''));
            if ($ts !== false && $ts >= $todayTs) {
                $upcoming[] = [
                    'title'    => $item['activity'],
                    'subtitle' => $item['notes'] ?: 'Meeting Kelompok',
                    'date'     => date('Y-m-d', $ts),
                    'time'     => $item['time'] ?? '',
                    'type'     => 'Meeting',
                    'nav'      => 'meetingLink',
                    'diffDays' => (int) round(($ts - $todayTs) / 86400),
                ];
            }
        }

        usort($upcoming, static function ($a, $b) {
            return strcmp($a['date'] . ' ' . $a['time'], $b['date'] . ' ' . $b['time']);
        });
        $data['upcomingDeadlines'] = array_slice($upcoming, 0, 6);

        return view('Pages/homepage', $data);
    }

    public function getMatkulDetails($id_matkul)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $matkulModel = new MatkulModel();
        $matkul = $matkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->first();
        if (!$matkul) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Mata kuliah tidak ditemukan']);
        }

        $materiModel = new MateriModel();
        $materis = $materiModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll();

        $tugasModel = new TugasModel();
        $tugass = $tugasModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll();

        $catatanMatkulModel = new CatatanMatkulModel();
        $catatans = $catatanMatkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll();

        return $this->response->setJSON([
            'matkul'   => $matkul,
            'materis'  => $materis,
            'tugass'   => $tugass,
            'catatans' => $catatans,
        ]);
    }

    public function profile()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userModel = new UserModel();
        $userId = (int) $session->get('id_user');
        $data['user'] = $userModel->find($userId);

        return view('Pages/profile/profile', $data);
    }

    public function login()
    {
        helper(['form']);
        return view('Pages/login');
    }

    public function healthCheck()
    {
        $parsed = \App\Libraries\PostgresBootstrapper::parseUrl();
        $info = [
            'has_database_url' => $parsed !== null,
            'schema'           => $parsed['schema'] ?? null,
            'ext_pgsql'        => extension_loaded('pgsql'),
            'ext_pdo_pgsql'    => extension_loaded('pdo_pgsql'),
            'db_driver'        => config('Database')->default['DBDriver'] ?? null,
            'session_driver'   => config('Session')->driver ?? null,
            'bootstrap_error'  => null,
            'ci_db_ok'         => false,
            'ci_db_error'      => null,
            'users_count'      => null,
        ];

        try {
            $db = \Config\Database::connect();
            $row = $db->query('SELECT COUNT(*) AS c FROM users')->getRowArray();
            $info['ci_db_ok'] = true;
            $info['users_count'] = (int) ($row['c'] ?? 0);
        } catch (\Throwable $e) {
            $msg = preg_replace('/password=\S+/i', 'password=***', $e->getMessage()) ?? $e->getMessage();
            $info['ci_db_error'] = get_class($e) . ': ' . mb_substr($msg, 0, 220);
        }

        return $this->response->setJSON($info);
    }

    public function loginUser()
    {
        $session = session();
        $userModel = new UserModel();
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $data = $userModel->where('email', $email)->first();
        if ($data) {
            $storedPass = (string) $data['password'];
            $isValid = password_verify($password, $storedPass) || hash_equals($storedPass, $password);

            if ($isValid) {
                // Auto-upgrade legacy plaintext passwords to bcrypt hash on login
                if (!password_get_info($storedPass)['algo']) {
                    $userModel->update($data['id_user'], [
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                    ]);
                }

                $session->regenerate(true);
                $session->set([
                    'id_user'   => $data['id_user'],
                    'nama'      => $data['nama'],
                    'email'     => $data['email'],
                    'username'  => $data['username'],
                    'semester'  => $data['semester'],
                    'nim'       => $data['nim'],
                    'prodi'     => $data['prodi'],
                    'instansi'  => $data['instansi'],
                    'logged_in' => true,
                ]);
                return redirect()->to('/StudentPlanning');
            }

            $session->setFlashdata('msg', 'Password yang Anda masukkan salah.');
            return redirect()->to('/');
        }

        $session->setFlashdata('msg', 'Email tidak ditemukan.');
        return redirect()->to('/');
    }

    public function demoLogin()
    {
        $session = session();
        $userModel = new UserModel();
        $demo = $userModel->where('email', 'demo@remindme.app')->first();

        if (!$demo) {
            \App\Libraries\PostgresBootstrapper::ensureReady(true);
            $demo = $userModel->where('email', 'demo@remindme.app')->first();
        }

        if (!$demo) {
            $id = $userModel->insert([
                'nama'     => 'Taufik (Demo Student)',
                'email'    => 'demo@remindme.app',
                'username' => 'taufik_demo',
                'password' => password_hash('demo123', PASSWORD_DEFAULT),
                'semester' => '6',
                'nim'      => '32602200001',
                'prodi'    => 'Teknik Informatika',
                'instansi' => 'UNISSULA Semarang',
            ]);
            $demo = $userModel->find($id);
        }

        if ($demo) {
            $session->regenerate(true);
            $session->set([
                'id_user'   => $demo['id_user'],
                'nama'      => $demo['nama'],
                'email'     => $demo['email'],
                'username'  => $demo['username'] ?? 'taufik_demo',
                'semester'  => $demo['semester'] ?? '6',
                'nim'       => $demo['nim'] ?? '',
                'prodi'     => $demo['prodi'] ?? '',
                'instansi'  => $demo['instansi'] ?? '',
                'logged_in' => true,
            ]);
            return redirect()->to('/StudentPlanning')->with('toast_success', 'Masuk sebagai Akun Demo! Silakan coba semua fitur RemindMe & AI Assistant.');
        }

        return redirect()->to('/')->with('msg', 'Gagal menyiapkan akun demo. Silakan daftar akun baru.');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/')->with('success_msg', 'Anda telah berhasil keluar.');
    }

    public function register()
    {
        helper(['form']);
        return view('Pages/register');
    }

    public function registerUser()
    {
        $userModel = new UserModel();
        $nama = trim((string) $this->request->getPost('nama'));
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 3) {
            return redirect()->to('/register')->with('msg', 'Mohon isi nama, email yang valid, dan password minimal 3 karakter.');
        }

        if ($userModel->where('email', $email)->first()) {
            return redirect()->to('/register')->with('msg', 'Email tersebut sudah terdaftar. Silakan gunakan email lain atau Sign In.');
        }

        $userModel->save([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/')->with('success_msg', 'Akun berhasil dibuat! Silakan Sign In.');
    }

    public function updateProfile()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userModel = new UserModel();
        $userId = (int) $session->get('id_user');
        $email = trim((string) $this->request->getPost('email'));

        // Prevent changing email to one already used by another user
        $conflict = $userModel->where('email', $email)->where('id_user !=', $userId)->first();
        if ($conflict) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Email sudah digunakan oleh akun lain.');
        }

        $data = [
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => $email,
            'semester' => trim((string) $this->request->getPost('semester')),
            'nim'      => trim((string) $this->request->getPost('nim')),
            'prodi'    => trim((string) $this->request->getPost('prodi')),
            'instansi' => trim((string) $this->request->getPost('instansi')),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $data);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Profil berhasil diperbarui.');
    }

    public function updateProfilePicture()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userModel = new UserModel();
        $userId = (int) $session->get('id_user');
        $file = $this->request->getFile('profile_picture');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Gagal mengunggah foto profil.');
        }

        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Format foto harus JPG, PNG, atau WEBP.');
        }

        if ($file->getSizeByUnit('mb') > 2) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Ukuran foto maksimal 2 MB.');
        }

        $existing = $userModel->find($userId);
        $oldPic = $existing['profile_picture'] ?? '';
        if ($oldPic && is_file(FCPATH . 'uploads/' . $oldPic)) {
            @unlink(FCPATH . 'uploads/' . $oldPic);
        }

        $uploadDir = FCPATH . 'uploads/';
        if (!is_writable($uploadDir)) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Mode serverless cloud: upload foto profil dinonaktifkan pada disk read-only.');
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);
        $userModel->update($userId, ['profile_picture' => $newName]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Foto profil berhasil diperbarui.');
    }
}
