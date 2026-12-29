<?php

namespace App\Controllers;

use App\Models\JadwalMatkulsModel;

class JadwalMatkulController extends BaseController
{
    public function input_jadwal_matkul()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $jadwalmatkulsModel = new JadwalMatkulsModel();
        $jadwalmatkulsModel->save([
            'matkul'   => trim((string) $this->request->getPost('matkul')),
            'semester' => (int) $this->request->getPost('semester'),
            'hari'     => trim((string) $this->request->getPost('hari')),
            'mulai'    => $this->request->getPost('mulai'),
            'selesai'  => $this->request->getPost('selesai'),
            'ruangan'  => trim((string) $this->request->getPost('ruangan')),
            'id_user'  => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function get_jadwal_matkul($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $jadwalmatkulsModel = new JadwalMatkulsModel();
        $jadwal = $jadwalmatkulsModel->where('id_jadwalmatkul', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$jadwal) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($jadwal);
    }

    public function update_jadwal_matkul()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $jadwalmatkulsModel = new JadwalMatkulsModel();
        $id = $this->request->getPost('id_jadwalmatkul');

        if ($jadwalmatkulsModel->where('id_jadwalmatkul', $id)->where('id_user', $userId)->first()) {
            $jadwalmatkulsModel->update($id, [
                'matkul'   => trim((string) $this->request->getPost('matkul')),
                'semester' => (int) $this->request->getPost('semester'),
                'hari'     => trim((string) $this->request->getPost('hari')),
                'mulai'    => $this->request->getPost('mulai'),
                'selesai'  => $this->request->getPost('selesai'),
                'ruangan'  => trim((string) $this->request->getPost('ruangan')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function delete_jadwal_matkul()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_jadwalmatkul');
        $jadwalmatkulsModel = new JadwalMatkulsModel();
        $jadwalmatkulsModel->where('id_jadwalmatkul', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal kuliah berhasil dihapus.');
    }
}
