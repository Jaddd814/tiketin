<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends AppController
{
    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to($this->beranda(session('role')));
        }

        return view('auth/login', ['title' => 'Masuk - TIKETIN']);
    }

    public function processLogin()
    {
        if (! $this->cek(
            ['email' => 'required|valid_email', 'password' => 'required'],
            ['email' => 'Email', 'password' => 'Password']
        )) {
            return $this->kembaliDenganError();
        }

        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        session()->regenerate(); // cegah session fixation
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'role'      => $user['role'],
        ]);

        return redirect()->to($this->beranda($user['role']))->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session('logged_in')) {
            return redirect()->to($this->beranda(session('role')));
        }

        return view('auth/register', ['title' => 'Daftar - TIKETIN']);
    }

    public function processRegister()
    {
        $ok = $this->cek([
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'phone'            => 'permit_empty|numeric|min_length[8]|max_length[15]',
            'password'         => 'required|min_length[6]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ], [
            'name' => 'Nama', 'email' => 'Email', 'phone' => 'No. HP',
            'password' => 'Password', 'password_confirm' => 'Konfirmasi password',
        ]);

        if (! $ok) {
            return $this->kembaliDenganError();
        }

        (new UserModel())->insert([
            'name'     => trim($this->request->getPost('name')),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'phone'    => $this->request->getPost('phone') ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer', // pendaftar publik selalu customer
            'status'   => 'active',
        ]);

        return redirect()->to(base_url('login'))->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'))->with('success', 'Anda telah logout.');
    }

    private function beranda(string $role): string
    {
        return base_url($role === 'admin' ? 'admin/dashboard' : 'customer/dashboard');
    }
}
