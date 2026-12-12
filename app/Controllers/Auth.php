<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register() 
    { 
        return view('auth/register'); 
    }

    public function attemptRegister()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm'  => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new UserModel())->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);
        return redirect()->to('/login')->with('success', 'Registered. Please log in.');
    }

    public function login() 
    { 
        return view('auth/login'); 
    }

    public function attemptLogin()
    {
        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();
        if (! $user || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }
        session()->regenerate();
        session()->set([
            'user_id' => $user['id'],
            'name'    => $user['name'],
            'role'    => $user['role'],
        ]);
        return redirect()->to($user['role'] === 'admin' ? '/admin/restaurants' : '/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}