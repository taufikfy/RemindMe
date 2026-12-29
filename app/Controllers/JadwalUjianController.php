<?php

namespace App\Controllers;

use App\Models\JadwalUjianModel;

class JadwalUjianController extends BaseController
{
    public function input_jadwal_ujian()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $jadwalujianModel = new JadwalUjianModel();
        $jadwalujianModel->save([
            'matkul'  => trim((string) $this->request->getPost('matkul')),
            'hari'    => trim((string) $this->request->getPost('hari')),
            'mulai'   => $this->request->getPost('mulai'),
            'selesai' => $this->request->getPost('selesai'),
            'ruangan' => trim((string) $this->request->getPost('ruangan')),
            'id_user' => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal ujian berhasil ditambahkan.');
    }

    public function get_jadwal_ujian($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $jadwalujianModel = new JadwalUjianModel();
        $data = $jadwalujianModel->where('id_jadwalujian', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($data);
    }

    public function update_jadwal_ujian()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $jadwalujianModel = new JadwalUjianModel();
        $id = $this->request->getPost('id_jadwalujian');

        if ($jadwalujianModel->where('id_jadwalujian', $id)->where('id_user', $userId)->first()) {
            $jadwalujianModel->update($id, [
                'matkul'  => trim((string) $this->request->getPost('matkul')),
                'hari'    => trim((string) $this->request->getPost('hari')),
                'mulai'   => $this->request->getPost('mulai'),
                'selesai' => $this->request->getPost('selesai'),
                'ruangan' => trim((string) $this->request->getPost('ruangan')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal ujian berhasil diperbarui.');
    }

    public function delete_jadwal_ujian()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_jadwalujian');
        $jadwalujianModel = new JadwalUjianModel();
        $jadwalujianModel->where('id_jadwalujian', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal ujian berhasil dihapus.');
    }
}
