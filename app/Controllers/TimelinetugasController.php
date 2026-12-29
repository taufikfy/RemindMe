<?php

namespace App\Controllers;

use App\Models\TimelinetugasModel;

class TimelinetugasController extends BaseController
{
    public function input_timelinetugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $timelinetugasModel = new TimelinetugasModel();
        $timelinetugasModel->save([
            'matkul'    => trim((string) $this->request->getPost('matkul')),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'deadline'  => $this->request->getPost('deadline'),
            'id_user'   => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Timeline tugas berhasil ditambahkan.');
    }

    public function get_timelinetugas($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $timelinetugasModel = new TimelinetugasModel();
        $data = $timelinetugasModel->where('id_timelinetugas', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($data);
    }

    public function update_timelinetugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $timelinetugasModel = new TimelinetugasModel();
        $id = $this->request->getPost('id_timelinetugas');

        if ($timelinetugasModel->where('id_timelinetugas', $id)->where('id_user', $userId)->first()) {
            $timelinetugasModel->update($id, [
                'matkul'    => trim((string) $this->request->getPost('matkul')),
                'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
                'deadline'  => $this->request->getPost('deadline'),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Timeline tugas berhasil diperbarui.');
    }

    public function delete_timelinetugas()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_timelinetugas');
        $timelinetugasModel = new TimelinetugasModel();
        $timelinetugasModel->where('id_timelinetugas', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Timeline tugas berhasil dihapus.');
    }
}
