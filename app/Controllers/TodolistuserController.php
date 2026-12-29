<?php

namespace App\Controllers;

use App\Models\TodolistuserModel;

class TodolistuserController extends BaseController
{
    public function input_todolistuser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $todolistuserModel = new TodolistuserModel();
        $todolistuserModel->save([
            'catatan'    => trim((string) $this->request->getPost('catatan')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'priority'   => !empty($this->request->getPost('priorityUser')) ? 1 : 0,
            'selesai'    => !empty($this->request->getPost('selesaiUser')) ? 1 : 0,
            'id_user'    => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List berhasil ditambahkan.');
    }

    public function get_todolistuser($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $todolistuserModel = new TodolistuserModel();
        $data = $todolistuserModel->where('id_todolistuser', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }
        return $this->response->setJSON($data);
    }

    public function update_todolistuser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $todolistuserModel = new TodolistuserModel();
        $id = $this->request->getPost('id_todolistuser');

        if ($todolistuserModel->where('id_todolistuser', $id)->where('id_user', $userId)->first()) {
            $todolistuserModel->update($id, [
                'catatan'    => trim((string) $this->request->getPost('catatan')),
                'keterangan' => trim((string) $this->request->getPost('keterangan')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List berhasil diperbarui.');
    }

    public function delete_todolistuser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_todolistuser');
        $todolistuserModel = new TodolistuserModel();
        $todolistuserModel->where('id_todolistuser', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List berhasil dihapus.');
    }

    public function update_priorityuser($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $todolistuserModel = new TodolistuserModel();
        if (!$todolistuserModel->where('id_todolistuser', $id)->where('id_user', $userId)->first()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $payload = $this->request->getJSON(true) ?? [];
        $priority = !empty($payload['priorityUser']) ? 1 : 0;
        $todolistuserModel->update($id, ['priority' => $priority]);

        return $this->response->setJSON(['success' => true, 'priority' => $priority]);
    }

    public function update_selesaiuser($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $todolistuserModel = new TodolistuserModel();
        if (!$todolistuserModel->where('id_todolistuser', $id)->where('id_user', $userId)->first()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $payload = $this->request->getJSON(true) ?? [];
        $selesai = !empty($payload['selesaiUser']) ? 1 : 0;
        $todolistuserModel->update($id, ['selesai' => $selesai]);

        return $this->response->setJSON(['success' => true, 'selesai' => $selesai]);
    }
}
