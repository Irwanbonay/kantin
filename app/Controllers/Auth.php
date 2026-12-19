<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        return view('home/index');
    }

    public function login()
    {
        if (strtolower($this->request->getMethod()) === 'post') {
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');

            // Ganti validasi ini jika sudah memakai tabel user di database
            if ($username === 'admin' && $password === 'admin123') {
                session()->set([
                    'isLoggedIn' => true,
                    'username'   => $username,
                    'role'       => 'Administrator',
                ]);

                return redirect()->to('/dashboard')->with('success', 'Berhasil masuk ke Kantin App.');
            }

            return redirect()->back()->withInput()->with('error', 'Username atau password tidak sesuai.');
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}