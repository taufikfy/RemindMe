<?php

namespace App\Controllers;

use App\Models\MeetingModel;

class MeetingController extends BaseController
{
    public function input_meeting()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $meetingModel = new MeetingModel();
        $meetingModel->save([
            'date'     => $this->request->getPost('date'),
            'time'     => $this->request->getPost('time'),
            'activity' => trim((string) $this->request->getPost('activity')),
            'notes'    => trim((string) $this->request->getPost('notes')),
            'id_user'  => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal meeting berhasil ditambahkan.');
    }

    public function get_meeting($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $meetingModel = new MeetingModel();
        $meeting = $meetingModel->where('id_meeting', $id)->where('id_user', (int) $session->get('id_user'))->first();
        if (!$meeting) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        return $this->response->setJSON($meeting);
    }

    public function update_meeting()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $userId = (int) $session->get('id_user');
        $meetingModel = new MeetingModel();
        $id = $this->request->getPost('id_meeting');

        if ($meetingModel->where('id_meeting', $id)->where('id_user', $userId)->first()) {
            $meetingModel->update($id, [
                'date'     => $this->request->getPost('date'),
                'time'     => $this->request->getPost('time'),
                'activity' => trim((string) $this->request->getPost('activity')),
                'notes'    => trim((string) $this->request->getPost('notes')),
            ]);
        }

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal meeting berhasil diperbarui.');
    }

    public function delete_meeting()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id_meeting');
        $meetingModel = new MeetingModel();
        $meetingModel->where('id_meeting', $id)->where('id_user', (int) $session->get('id_user'))->delete();

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Jadwal meeting berhasil dihapus.');
    }
}
