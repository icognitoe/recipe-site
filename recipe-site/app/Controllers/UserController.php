<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RecipeModel;
use App\Models\FavouriteModel;

class UserController extends BaseController
{
    // REGISTER
    public function register()
    {
        // If already logged in, send them home
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        $data = ['title' => 'Register', 'errors' => []];

        if ($this->request->getMethod() === 'post') {
            $model = new UserModel();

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

            // Hash the password — never store plain text
            $model->insert([
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash(
                    $this->request->getPost('password'),
                    PASSWORD_BCRYPT
                ),
            ]);

            // Log them straight in after registering
            $user = $model->findByEmail($this->request->getPost('email'));
            session()->set([
                'user_id'  => $user['id'],
                'username' => $user['username'],
                'logged_in' => true,
            ]);

            return redirect()->to('/')->with('success', 'Welcome to RecipeHub, ' . $user['username'] . '!');
        }

        return view('user/register', $data);
    }

    // LOGIN

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        $data = ['title' => 'Login', 'errors' => []];

        if ($this->request->getMethod() === 'post') {
            $model = new UserModel();
            $email = $this->request->getPost('email');
            $pass  = $this->request->getPost('password');

            $user = $model->findByEmail($email);

            // Check user exists AND password matches hash
            if (! $user || ! password_verify($pass, $user['password'])) {
                $data['errors']['login'] = 'Invalid email or password.';
                return view('user/login', $data);
            }

            // Store user info in session
            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
            ]);

            return redirect()->to('/')->with('success', 'Welcome back, ' . $user['username'] . '!');
        }

        return view('user/login', $data);
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/user/login')->with('success', 'You have been logged out.');
    }


    // PROFILE — shows user's own recipes and favourites
    
    public function profile()
    {
        if (! session()->get('user_id')) {
            return redirect()->to('/user/login');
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