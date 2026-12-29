<?php

namespace App\Controllers;

use App\Models\CatatanMatkulModel;

class CatatanController extends BaseController
{
    public function input_catatan()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $catatanModel = new CatatanMatkulModel();
        $catatanModel->save([
            'catatan'   => trim((string) $this->request->getPost('catatan')),
            'id_user'   => (int) $session->get('id_user'),
            'id_matkul' => $this->request->getPost('id_matkul'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Catatan mata kuliah berhasil ditambahkan.');
    }

    public function get_catatan($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $catatanModel = new CatatanMatkulModel();
        $data = $catatanModel->where('id_catatan', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($data);
    }

    public function update_catatan()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $catatanModel = new CatatanMatkulModel();
        $id = $this->request->getPost('id_catatan');

        if ($catatanModel->where('id_catatan', $id)->where('id_user', $userId)->first()) {
            $catatanModel->update($id, [
                'catatan' => trim((string) $this->request->getPost('catatan')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Catatan berhasil diperbarui.');
    }

    public function delete_catatan()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_catatan');
        $catatanModel = new CatatanMatkulModel();
        $catatanModel->where('id_catatan', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Catatan berhasil dihapus.');
    }
}
