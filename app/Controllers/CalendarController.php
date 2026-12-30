<?php

namespace App\Controllers;

use App\Models\KalenderModel;

class CalendarController extends BaseController
{
    public function getNotes()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $year = (int) $this->request->getGet('year');
        $month = (int) $this->request->getGet('month') + 1;
        if ($year < 1970 || $year > 2100 || $month < 1 || $month > 12) {
            return $this->response->setJSON([]);
        }

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));

        $kalenderModel = new KalenderModel();
        $userId = (int) $session->get('id_user');
        $notes = $kalenderModel->where('id_user', $userId)
                               ->where('tanggal >=', $startDate)
                               ->where('tanggal <=', $endDate)
                               ->findAll();

        $notesArray = [];
        foreach ($notes as $note) {
            $notesArray[$note['tanggal']] = $note['catatan'];
        }

        return $this->response->setJSON($notesArray);
    }

    public function saveNote()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $data = $this->request->getJSON(true) ?? [];
        $date = $data['date'] ?? '';
        $note = trim((string) ($data['note'] ?? ''));
        $userId = (int) $session->get('id_user');

        if ($date === '') {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid date']);
        }

        $kalenderModel = new KalenderModel();
        $existingNote = $kalenderModel->where('id_user', $userId)->where('tanggal', $date)->first();

        if ($existingNote) {
            $kalenderModel->update($existingNote['id_kalender'], ['catatan' => $note]);
        } else {
            $kalenderModel->save([
                'id_user' => $userId,
                'tanggal' => $date,
                'catatan' => $note,
            ]);
        }

        return $this->response->setStatusCode(200)->setJSON(['success' => true]);
    }

    public function deleteNote()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $data = $this->request->getJSON(true) ?? [];
        $date = $data['date'] ?? '';
        $userId = (int) $session->get('id_user');

        $kalenderModel = new KalenderModel();
        $kalenderModel->where('id_user', $userId)->where('tanggal', $date)->delete();

        return $this->response->setStatusCode(200)->setJSON(['success' => true]);
    }
}
