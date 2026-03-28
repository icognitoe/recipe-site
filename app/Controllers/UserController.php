<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RecipeModel;
use App\Models\FavouriteModel;

class UserController extends BaseController
{
    // ────────────────────────────────────────────────────────────
    // REGISTER
    // ────────────────────────────────────────────────────────────
    public function register()
    {
        // Already logged in — go home
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $data = ['title' => 'Register', 'errors' => []];

        if ($this->request->getMethod() === 'post') {

            $rules = [
                'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]',
                'confirm'  => 'required|matches[password]',
            ];

            $messages = [
                'username' => ['is_unique' => 'That username is already taken.'],
                'email'    => ['is_unique'  => 'An account with that email already exists.'],
                'confirm'  => ['matches'    => 'Passwords do not match.'],
            ];

            if (! $this->validate($rules, $messages)) {
                $data['errors'] = $this->validator->getErrors();
                return view('user/register', $data);
            }

            $model = new UserModel();
            $model->insert([
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash(
                    $this->request->getPost('password'),
                    PASSWORD_BCRYPT
                ),
            ]);

            // Log them in straight after registering
            $user = $model->findByEmail($this->request->getPost('email'));

            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
            ]);

            session()->setFlashdata('success', 'Welcome to RecipeHub, ' . $user['username'] . '! You are now logged in.');

            return redirect()->to(base_url('/'));
        }

        return view('user/register', $data);
    }

    // ────────────────────────────────────────────────────────────
    // LOGIN
    // ────────────────────────────────────────────────────────────
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $data = ['title' => 'Login', 'errors' => []];

        if ($this->request->getMethod() === 'post') {
            $model = new UserModel();
            $email = $this->request->getPost('email');
            $pass  = $this->request->getPost('password');

            $user = $model->findByEmail($email);

            if (! $user || ! password_verify($pass, $user['password'])) {
                $data['errors']['login'] = 'Invalid email or password. Please try again.';
                return view('user/login', $data);
            }

            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
            ]);

            session()->setFlashdata('success', 'Welcome back, ' . $user['username'] . '! You are now logged in.');

            return redirect()->to(base_url('/'));
        }

        return view('user/login', $data);
    }

    // ────────────────────────────────────────────────────────────
    // LOGOUT
    // ────────────────────────────────────────────────────────────
    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('success', 'You have been logged out successfully.');
        return redirect()->to(base_url('user/login'));
    }

    // ────────────────────────────────────────────────────────────
    // PROFILE
    // ────────────────────────────────────────────────────────────
    public function profile()
    {
        if (! session()->get('logged_in')) {
            session()->setFlashdata('error', 'Please log in to view your profile.');
            return redirect()->to(base_url('user/login'));
        }

        $userId = session()->get('user_id');

        $data = [
            'title'      => 'My Profile',
            'recipes'    => (new RecipeModel())->getByUser($userId),
            'favourites' => (new FavouriteModel())->getFavouritesForUser($userId),
        ];

        return view('user/profile', $data);
    }
}