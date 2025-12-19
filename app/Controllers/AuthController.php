<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();
        // if ($user && password_verify($password, $user['password']))
        if ($user && $password == $user['password'])
        {
            $session->set([
                'user_id' => $user['id_user'],
                'username' => $user['username'],
                'role' => $user['role'],
                'isLoggedIn' => true,
            ]);
            
            session()->setFlashdata('welcome', 'Selamat datang, ' . $user['username'] . '!');
            return redirect()->to('/');
                // ->with('alertType', 'success')
                // ->with('alertTitle', 'Welcome')
                // ->with('alertMessage', 'Selamat datang, ' . $user['username'] . '!');
            
        }
        session()->setFlashdata('error', 'Username atau password salah');
        return redirect()->back();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
