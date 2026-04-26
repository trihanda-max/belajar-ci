<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    function __construct()
    {
    helper('form');
    }

    public function login()
    {
    if ($this->request->getPost()) {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $dataUser = [
            'username' => 'Tri', 
            'password' => '202cb962ac59075b964b07152d234b70', 
            'role' => 'admin', 
            'email' => 'trihandayani@gmail.com'
            ];

        if (strtolower($username) == strtolower($dataUser['username'])) {
            if (md5($password) == $dataUser['password']) {

         session()->destroy(); //  TAMBAH INI (hapus session lama)

    session()->set([
        'username' => $dataUser['username'],
        'role' => $dataUser['role'],
        'isLoggedIn' => TRUE,
        'email' => $dataUser['email'],b 
        'waktu_login' => date('Y-m-d H:i:s'),
        'status' => 'Sudah Login',
    ]);

    
    return redirect()->to(base_url('/'));

            } else {
                session()->setFlashdata('failed', 'Username & Password Salah');
                return redirect()->back();
                }
        } else {
            session()->setFlashdata('failed', 'Username Tidak Ditemukan');
            return redirect()->back();
            }
    } else {
        return view('v_login');
        }
    }

    public function logout()
    {
    session()->destroy();
    return redirect()->to('login');
    }
}