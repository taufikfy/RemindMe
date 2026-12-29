<?php

namespace App\Controllers;

use App\Models\BelajarModel;

class BelajarController extends BaseController
{
    public function input_belajar()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $belajarModel = new BelajarModel();
        $belajarModel->save([
            'date'     => $this->request->getPost('date'),
            'time'     => $this->request->getPost('time'),
            'activity' => trim((string) $this->request->getPost('activity')),
            'notes'    => trim((string) $this->request->getPost('notes')),
            'id_user'  => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal belajar berhasil ditambahkan.');
    }

    public function get_belajar($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $belajarModel = new BelajarModel();
        $belajar = $belajarModel->where('id_belajar', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$belajar) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($belajar);
    }

    public function update_belajar()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $belajarModel = new BelajarModel();
        $id = $this->request->getPost('id_belajar');

        if ($belajarModel->where('id_belajar', $id)->where('id_user', $userId)->first()) {
            $belajarModel->update($id, [
                'date'     => $this->request->getPost('date'),
                'time'     => $this->request->getPost('time'),
                'activity' => trim((string) $this->request->getPost('activity')),
                'notes'    => trim((string) $this->request->getPost('notes')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal belajar berhasil diperbarui.');
    }

    public function delete_belajar()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_belajar');
        $belajarModel = new BelajarModel();
        $belajarModel->where('id_belajar', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal belajar berhasil dihapus.');
    }
}
