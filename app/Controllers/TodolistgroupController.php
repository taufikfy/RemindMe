<?php

namespace App\Controllers;

use App\Models\TodolistgroupModel;

class TodolistgroupController extends BaseController
{
    public function input_todolistgroup()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $todolistgroupModel = new TodolistgroupModel();
        $todolistgroupModel->save([
            'catatan'    => trim((string) $this->request->getPost('catatan')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'priority'   => !empty($this->request->getPost('priority')) ? 1 : 0,
            'selesai'    => !empty($this->request->getPost('selesai')) ? 1 : 0,
            'id_user'    => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List Group berhasil ditambahkan.');
    }

    public function get_todolistgroup($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $todolistgroupModel = new TodolistgroupModel();
        $data = $todolistgroupModel->where('id_todolistgroup', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }
        return $this->response->setJSON($data);
    }

    public function update_todolistgroup()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $todolistgroupModel = new TodolistgroupModel();
        $id = $this->request->getPost('id_todolistgroup');

        if ($todolistgroupModel->where('id_todolistgroup', $id)->where('id_user', $userId)->first()) {
            $todolistgroupModel->update($id, [
                'catatan'    => trim((string) $this->request->getPost('catatan')),
                'keterangan' => trim((string) $this->request->getPost('keterangan')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List Group berhasil diperbarui.');
    }

    public function delete_todolistgroup()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_todolistgroup');
        $todolistgroupModel = new TodolistgroupModel();
        $todolistgroupModel->where('id_todolistgroup', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'To-Do List Group berhasil dihapus.');
    }

    public function update_prioritygroup($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $todolistgroupModel = new TodolistgroupModel();
        if (!$todolistgroupModel->where('id_todolistgroup', $id)->where('id_user', $userId)->first()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $payload = $this->request->getJSON(true) ?? [];
        $priority = !empty($payload['priority']) ? 1 : 0;
        $todolistgroupModel->update($id, ['priority' => $priority]);

        return $this->response->setJSON(['success' => true, 'priority' => $priority]);
    }

    public function update_selesaigroup($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $userId = (int) $session->get('id_user');
        $todolistgroupModel = new TodolistgroupModel();
        if (!$todolistgroupModel->where('id_todolistgroup', $id)->where('id_user', $userId)->first()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $payload = $this->request->getJSON(true) ?? [];
        $selesai = !empty($payload['selesai']) ? 1 : 0;
        $todolistgroupModel->update($id, ['selesai' => $selesai]);

        return $this->response->setJSON(['success' => true, 'selesai' => $selesai]);
    }
}
