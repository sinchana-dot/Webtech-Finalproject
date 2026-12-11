<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $data = [
            'error' => '',
            'success' => session()->getFlashdata('success') ?? ''
        ];

        if ($this->request->is('post')) {

            $email = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            $model = new UserModel();

            $user = $model->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {

                session()->regenerate(true);

                session()->set([
                    'user_id' => $user['user_id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to(site_url('admin'));
                }

                return redirect()->to(site_url('/'));
            }

            $data['error'] = 'Invalid email or password.';
        }

        return view('auth/login', $data);
    }

    public function register()
    {
        $data = [
            'message' => '',
            'messageType' => 'danger'
        ];

        if ($this->request->is('post')) {

            $name = trim((string) $this->request->getPost('name'));
            $email = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');
            $confirm = (string) $this->request->getPost('confirm_password');

            $model = new UserModel();

            if ($name === '' || strlen($name) > 100 ||
                strlen($email) > 100 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $data['message'] = 'Enter a valid name and email.';

            } elseif (strlen($password) < 8) {

                $data['message'] = 'Password must contain at least 8 characters.';

            } elseif ($password !== $confirm) {

                $data['message'] = 'Passwords do not match.';

            } elseif ($model->where('email', $email)->first()) {

                $data['message'] = 'Email already registered.';

            } else {

                $saved = $model->insert([
                    'name' => $name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'user'
                ]);

                if ($saved) {
                    return redirect()->to(site_url('login'))
                        ->with('success', 'Registration successful! You can now log in.');
                }

                $data['message'] = 'Registration failed.';
            }
        }

        return view('auth/register', $data);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}