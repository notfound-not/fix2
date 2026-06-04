<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->has('user')) {
            return redirect()->to('/');
        }

        $data['title'] = 'Login / Register | Bandung Computer';
        $data['active_menu'] = 'login';

        return view('layout/header', $data)
             . view('login', $data)
             . view('layout/footer');
    }

    public function login()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'Semua bidang formulir wajib diisi.');
        }

        $user = $userModel->checkLogin($email, $password);
        if ($user) {
            $session->set('user', $user);
            return redirect()->to('/profile')->with('success', 'Selamat datang kembali, ' . $user['fullName'] . '!');
        } else {
            return redirect()->back()->with('error', 'Email atau Password salah. Silakan coba lagi.');
        }
    }

    public function register()
    {
        $userModel = new UserModel();

        $fullName = $this->request->getPost('fullName');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (empty($fullName) || empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'Semua kolom pendaftaran wajib diisi.');
        }

        $userData = [
            'fullName' => $fullName,
            'email'    => $email,
            'password' => $password,
            'role'     => 'user'
        ];

        $registerStatus = $userModel->registerUser($userData);
        if ($registerStatus) {
            return redirect()->to('/auth')->with('success', 'Registrasi member berhasil! Silakan login.');
        } else {
            return redirect()->back()->with('error', 'Email sudah terdaftar. Gunakan alamat email lain.');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/')->with('success', 'Anda berhasil keluar session.');
    }
}
