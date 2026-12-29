<?php

namespace App\Controllers;

use App\Models\ProjectModel;

class ProjectController extends BaseController
{
    public function input_project()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $projectModel = new ProjectModel();
        $projectModel->save([
            'project'  => trim((string) $this->request->getPost('project')),
            'status'   => $this->request->getPost('status') ?: 'not_started',
            'deadline' => $this->request->getPost('deadline'),
            'id_user'  => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Group project berhasil ditambahkan.');
    }

    public function get_project($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $projectModel = new ProjectModel();
        $data = $projectModel->where('id_project', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($data);
    }

    public function update_project()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $projectModel = new ProjectModel();
        $id = $this->request->getPost('id_project');

        if ($projectModel->where('id_project', $id)->where('id_user', $userId)->first()) {
            $projectModel->update($id, [
                'project'  => trim((string) $this->request->getPost('project')),
                'status'   => $this->request->getPost('status') ?: 'not_started',
                'deadline' => $this->request->getPost('deadline'),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Group project berhasil diperbarui.');
    }

    public function delete_project()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_project');
        $projectModel = new ProjectModel();
        $projectModel->where('id_project', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Group project berhasil dihapus.');
    }
}
