<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function login()
{
    $data = ['error' => ''];

    // Check if the request is a POST submission
    if ($this->request->is('post')) {
        $user = $this->request->getPost('username');
        $pass = $this->request->getPost('password');

        $db = \Config\Database::connect();
        $row = $db->table('users')->getWhere(['username' => $user])->getRow();

        if ($row && password_verify($pass, $row->password)) {
            session()->set('user_id', $row->id);
            return redirect()->to('/dashboard');
        } else {
            $data['error'] = "Invalid username or password.";
        }
    }

    return view('login', $data);
}

public function register()
{
    $data = ['message' => ''];

    if ($this->request->is('post')) {
        $user = $this->request->getPost('username');
        $pass = $this->request->getPost('password');
        $conf = $this->request->getPost('confirm_password');

        $db = \Config\Database::connect();

        // 1. Check if passwords match
        if ($pass !== $conf) {
            $data['message'] = '<div class="alert alert-error">Passwords do not match!</div>';
        } 
        // 2. Check if username is taken
        elseif ($db->table('users')->getWhere(['username' => $user])->getRow()) {
            $data['message'] = '<div class="alert alert-error">Username already exists!</div>';
        } 
        // 3. Save User
        else {
            $db->table('users')->insert([
                'username' => $user,
                'password' => password_hash($pass, PASSWORD_DEFAULT),
                'role'     => 'operator'
            ]);
            $data['message'] = '<div class="alert alert-success">Registration successful! <a href="login">Sign In</a></div>';
        }
    }

    return view('register', $data);
}
public function dashboard()
{
    // 1. Session Security
    if (!session()->has('user_id')) {
        return redirect()->to('login');
    }

    $db = \Config\Database::connect();

    // 2. Handle Deletion
    if ($this->request->getGet('delete')) {
        $id = $this->request->getGet('delete');
        $db->table('products')->where('id', $id)->delete();
        return redirect()->to('dashboard');
    }

    // 3. Fetch Data
    $data['products'] = $db->table('products')
                           ->orderBy('id', 'DESC')
                           ->get()
                           ->getResultArray();

    return view('dashboard', $data);
}
public function logout()
{
    // Clear all session data
    session()->destroy();

    // Send them back to the login page with a success message
    return redirect()->to('login')->with('message', 'Logged out successfully.');
}
public function menu()
{
    // Security: Redirect to login if session doesn't exist
    if (!session()->has('user_id')) {
        return redirect()->to('login');
    }

    return view('menu'); // This looks for app/Views/menu.php
}
public function add_product()
{
    if (!session()->has('user_id')) {
        return redirect()->to('login');
    }

    if ($this->request->is('post')) {
        $db = \Config\Database::connect();
        
        $payload = [
            'name'     => $this->request->getPost('name'),
            'quantity' => $this->request->getPost('qty'),
            'price'    => $this->request->getPost('price'),
        ];

        if ($db->table('products')->insert($payload)) {
            // "with" creates the Flash Message
            return redirect()->to('dashboard')->with('success', 'Product successfully added to inventory!');
        } else {
            return redirect()->back()->with('error', 'Database error: Could not save item.');
        }
    }

    return view('add_product');
}
public function reports()
{
    // Security: Redirect to login if session doesn't exist
    if (!session()->has('user_id')) {
        return redirect()->to('login');
    }

    $db = \Config\Database::connect();

    // 1. Fetch Summary Data using Query Builder
    $summary = $db->table('products')
                  ->select('COUNT(id) as total_products, SUM(quantity) as total_items, SUM(quantity * price) as total_value')
                  ->get()
                  ->getRowArray();

    // 2. Fetch Detailed List
    $products = $db->table('products')
                   ->orderBy('name', 'ASC')
                   ->get()
                   ->getResultArray();

    $data = [
        'summary'  => $summary,
        'products' => $products
    ];

    return view('reports', $data);
}
}