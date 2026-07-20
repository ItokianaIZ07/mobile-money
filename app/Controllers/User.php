<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class User extends BaseController
{
    public function login()
    {
        if ($this->request->getMethod() !== 'post') {
            return view('/');
        }

        $model    = new UserModel();
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            
            $sessionData = [
                'id'         => $user['id'],
                'email'      => $user['email'],
            ];
            session()->set($sessionData);

            return redirect()->to('/caisse');
        }

        return view('login', [
            'error' => 'Identifiants invalides ou incorrects.'
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}