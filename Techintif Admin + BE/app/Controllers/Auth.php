<?php

namespace App\Controllers;

class Auth extends BaseController
{
    protected $modelName = 'App\Models\Users'; // Ubah sesuai dengan nama model Anda

    public function index()
    {
        return redirect()->to(site_url('login'));
    }

    public function login()
    {
        if (session('user_id')) {
            return redirect()->to(site_url('home'));
        }
        return view('auth/login');
    
    }

    public function loginProcess()
    {
        $post = $this->request->getPost();
        $query = $this->db->table('users')->getWhere(['email' => $post['email']]);
        $users = $query->getRow();
        if ($users) {
            if (password_verify($post['password'], $users->password)) {
                $params = [
                    'user_id' => $users->user_id,
                    'role' => $users->role // Asumsikan ada kolom 'role_admin' di tabel 'admin'
                ];
                session()->set($params);

                return redirect()->to(site_url('home'));
            } else {
                return redirect()->back()->with('error', 'Password tidak sesuai');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->remove('user_id');
        return redirect()->to(site_url('login'));
    }


}
