<?php

namespace App\Controllers;

use App\Models\MatkulModel;

class MatkulController extends BaseController
{
    public function input_matkul()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $matkulModel = new MatkulModel();
        $gambarName = 'kelas.svg';
        $gambar = $this->request->getFile('gambar');

        if ($gambar && $gambar->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$gambar->isValid() || $gambar->hasMoved()) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'File gambar tidak valid.');
            }
            $ext = strtolower($gambar->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Format gambar sampul harus JPG, PNG, WEBP, atau SVG.');
            }
            if ($gambar->getSizeByUnit('mb') > 2) {
                return redirect()->to('/StudentPlanning')->with('toast_error', 'Ukuran gambar sampul maksimal 2 MB.');
            }
            if (is_writable(ROOTPATH . 'public/uploads')) {
                $gambarName = $gambar->getRandomName();
                $gambar->move(ROOTPATH . 'public/uploads', $gambarName);
            }
        }

        $matkulModel->insert([
            'matkul'   => trim((string) $this->request->getPost('matkul')),
            'semester' => (int) $this->request->getPost('semester'),
            'gambar'   => $gambarName,
            'id_user'  => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function delete_matkul()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $matkulModel = new MatkulModel();
        $id_matkul = $this->request->getPost('id_matkul');

        $existing = $matkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->first();
        if ($existing) {
            if (!empty($existing['gambar']) && $existing['gambar'] !== 'kelas.svg' && is_file(ROOTPATH . 'public/uploads/' . $existing['gambar'])) {
                @unlink(ROOTPATH . 'public/uploads/' . $existing['gambar']);
            }
            $matkulModel->where('id_matkul', $id_matkul)->where('id_user', $userId)->delete();
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Mata kuliah berhasil dihapus.');
    }
}
