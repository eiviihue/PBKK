<?php
namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Login - FreshFruit Toko Buah']);
    }

    public function authenticate()
    {
        $user = (new UserModel())->where('email', trim((string) $this->request->getPost('email')))->first();
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->with('error', 'Email atau password salah.');
        }
        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);
        return redirect()->to($user['role'] === 'admin' ? '/admin/buah' : '/')->with('success', 'Selamat datang di FreshFruit!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }
}
