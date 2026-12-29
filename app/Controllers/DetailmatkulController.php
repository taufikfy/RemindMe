<?php

namespace App\Controllers;

use App\Models\MateriModel;
use App\Models\TugasModel;
use App\Models\CatatanMatkulModel;
use App\Models\MatkulModel;

class DetailmatkulController extends BaseController
{
    public function show($id_matkul = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $matkulModel = new MatkulModel();
        $matkul = $matkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->first();
        if (!$matkul) {
            return redirect()->to('/StudentPlanning');
        }

        $materiModel = new MateriModel();
        $tugasModel = new TugasModel();
        $catatanMatkulModel = new CatatanMatkulModel();

        $data = [
            'matkul'   => $matkul,
            'materis'  => $materiModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
            'tugass'   => $tugasModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
            'catatans' => $catatanMatkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
        ];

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
        $tugasModel = new TugasModel();
        $catatanMatkulModel = new CatatanMatkulModel();

        return $this->response->setJSON([
            'matkul'   => $matkul,
            'materis'  => $materiModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
            'tugass'   => $tugasModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
            'catatans' => $catatanMatkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->findAll(),
        ]);
    }

    public function input_materi()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $id_matkul = $this->request->getPost('matkul_id');

        if (empty($id_matkul) || !$this->isMatkulOwnedByUser($id_matkul, $userId)) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Mata kuliah tidak valid.');
        }

        $file = $this->request->getFile('materi');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Gagal mengunggah file materi.');
        }

        $ext = strtolower($file->getExtension());
        if ($ext !== 'pdf') {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Materi harus berupa file PDF.');
        }

        if ($file->getSizeByUnit('mb') > 10) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Ukuran file materi maksimal 10 MB.');
        }

        if (!is_dir('./assets/materi') || !is_writable('./assets/materi')) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Mode serverless cloud: upload file PDF materi membutuhkan storage eksternal.');
        }

        $fileName = $file->getName();
        $file->move('./assets/materi', $fileName, true);

        $materiModel = new MateriModel();
        $materiModel->insert([
            'materi'    => $fileName,
            'id_matkul' => $id_matkul,
            'id_user'   => $userId,
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Materi PDF berhasil diunggah.');
    }

    private function isMatkulOwnedByUser($id_matkul, int $userId): bool
    {
        $matkulModel = new MatkulModel();
        return $matkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->first() !== null;
    }

    public function resetMateri($id_matkul)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        if (!$id_matkul || !$this->isMatkulOwnedByUser($id_matkul, $userId)) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Mata kuliah tidak ditemukan']);
        }

        $materiModel = new MateriModel();
        $deleted = $materiModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->delete();

        if ($deleted) {
            return $this->response->setJSON(['message' => 'Semua materi berhasil dihapus']);
        }
        return $this->response->setJSON(['error' => 'Gagal menghapus materi']);
    }
}
