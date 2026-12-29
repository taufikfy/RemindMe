<?php

namespace App\Controllers;

use App\Models\TugasModel;

class TugasController extends BaseController
{
    private const ALLOWED_EXT = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'webp'];

    public function input_tugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $tugasModel = new TugasModel();
        $fileName = '';
        $file = $this->request->getFile('file');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->hasMoved()) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'File lampiran tidak valid.');
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, self::ALLOWED_EXT, true)) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Tipe file lampiran tidak diizinkan.');
            }
            if ($file->getSizeByUnit('mb') > 10) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Ukuran file tugas maksimal 10 MB.');
            }
            if (is_dir('./assets/tugas') && is_writable('./assets/tugas')) {
                $fileName = $file->getName();
                $file->move('./assets/tugas', $fileName, true);
            }
        }

        $data = [
            'namatugas' => trim((string) $this->request->getPost('namatugas')),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'deadline'  => $this->request->getPost('deadline'),
            'jam'       => $this->request->getPost('jam'),
            'file'      => $fileName,
            'id_matkul' => $this->request->getPost('id_matkul') ?: 1,
            'id_user'   => (int) $session->get('id_user'),
        ];

        $tugasModel->save($data);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Tugas berhasil ditambahkan.');
    }

    public function get_tugas($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $tugasModel = new TugasModel();
        $data = $tugasModel->where('id_tugas', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }
        return $this->response->setJSON($data);
    }

    public function update_tugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $tugasModel = new TugasModel();
        $id = $this->request->getPost('id_tugas');
        $existing = $tugasModel->where('id_tugas', $id)->where('id_user', $userId)->first();

        if (!$existing) {
            return redirect()->to('/StudentPlanning')->with('toast_error', 'Tugas tidak ditemukan.');
        }

        $data = [
            'namatugas' => trim((string) $this->request->getPost('namatugas')),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'deadline'  => $this->request->getPost('deadline'),
            'jam'       => $this->request->getPost('jam'),
            'id_matkul' => $this->request->getPost('id_matkul') ?: ($existing['id_matkul'] ?? 1),
        ];

        $file = $this->request->getFile('file');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->hasMoved()) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'File lampiran tidak valid.');
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, self::ALLOWED_EXT, true)) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Tipe file lampiran tidak diizinkan.');
            }
            if ($file->getSizeByUnit('mb') > 10) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Ukuran file tugas maksimal 10 MB.');
            }

            $oldFile = $existing['file'] ?? '';
            if ($oldFile && is_file('./assets/tugas/' . $oldFile)) {
                @unlink('./assets/tugas/' . $oldFile);
            }

            if (is_dir('./assets/tugas') && is_writable('./assets/tugas')) {
                $fileName = $file->getName();
                $file->move('./assets/tugas', $fileName, true);
                $data['file'] = $fileName;
            }
        }

        $tugasModel->update($id, $data);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Tugas berhasil diperbarui.');
    }

    public function delete_tugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $tugasModel = new TugasModel();
        $id = $this->request->getPost('id_tugas');
        $tugas = $tugasModel->where('id_tugas', $id)->where('id_user', $userId)->first();

        if ($tugas) {
            $filePath = './assets/tugas/' . ($tugas['file'] ?? '');
            if (!empty($tugas['file']) && is_file($filePath)) {
                @unlink($filePath);
            }
            $tugasModel->delete($id);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Tugas berhasil dihapus.');
    }
}
