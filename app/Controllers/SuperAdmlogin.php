<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class SuperAdmlogin extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function index()
    {
        return view('superlogin');
    }

    public function auth()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $this->adminModel
            ->where('email', $email)
            ->where('is_super_admin', 1)
            ->first();

        if ($admin && password_verify($password, $admin['password'])) {
            session()->set([
                'is_logged_in' => true,
                'is_super_admin' => true,
                'admin_id' => $admin['id'],
                'admin_name' => $admin['username']
            ]);
            return redirect()->to('superlogin');
        }

        return redirect()->back()->with('error', 'Invalid credentials or unauthorized access.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('superlogin')->with('success', 'Logged out successfully.');
    }
}
