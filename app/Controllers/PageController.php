<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function loginPage()
    {
        $data = ['error' => ''];

        if ($this->request->getMethod() === 'POST') {
            $user = $this->request->getPost('username');
            $pass = $this->request->getPost('password');

            $db = \Config\Database::connect();
            $query = $db->query("SELECT id, password FROM users WHERE username = ?", [$user]);
            $row = $query->getRow();

            if ($row && password_verify($pass, $row->password)) {
                session()->set('user_id', $row->id);
                return redirect()->to('/dashboard');
            } else {
                $data['error'] = "Invalid login.";
            }
        }

        return view('login', $data);
    }


    public function Registerpage()
{
    $data = [
        'message' => '', 
        'error'   => ''
    ];

    if ($this->request->getMethod() === 'POST') {
        // ... your registration logic ...
        // $data['message'] = "Registration Successful!";
    }

    return view('register', $data); // Passing $data makes $message available
    $data = ['error' => '', 'success' => ''];

    if ($this->request->getMethod() === 'POST') {
        $user = $this->request->getPost('username');
        $pass = $this->request->getPost('password');

        $db = \Config\Database::connect();

        // 1. Check if username already exists
        $check = $db->query("SELECT id FROM users WHERE username = ?", [$user])->getRow();

        if ($check) {
            $data['error'] = "Username already taken.";
        } else {
            // 2. Hash the password (CRITICAL for security)
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

            // 3. Insert into database
            $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
            $db->query($sql, [$user, $hashedPassword]);

            $data['success'] = "Registration successful! You can now login.";
        }
    }

    return view('register', $data);
}


}