<?php

namespace App\Controllers;

use App\Models\MessageModel;

class MessageController extends BaseController
{
    public function input_message()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $messageModel = new MessageModel();
        $messageModel->save([
            'message' => trim((string) $this->request->getPost('message')),
            'id_user' => (int) $session->get('id_user'),
        ]);

        return redirect()->to('/StudentPlanning')->with('toast_success', 'Pesan Anda berhasil dikirim.');
    }
}
