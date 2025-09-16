<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Login extends Controller
{
    public function index()
    {
        return view('login_view'); // Show login form
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Find user by email
        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $session->set([
                'user_id'      => $user['id'],
                'firstName'    => $user['firstName'],
                'email'        => $user['email'],
                // 'is_logged_in' => true
            ]);

            // 🔁 Redirect to intended enrollment if present in session
            if ($session->has('intended_enrollment')) {
                $enrollment = $session->get('intended_enrollment');
                $session->remove('intended_enrollment');

                $courseId = $enrollment['course_id'];
                $batchName = urlencode($enrollment['batch_name']);
                $price = $enrollment['price'];

                return redirect()->to("/courses/enroll/{$courseId}/{$batchName}/{$price}");
            }

            // 🔁 Redirect to course view if user was trying to view course before login
            if ($session->has('intended_course_id')) {
                $courseId = $session->get('intended_course_id');
                $session->remove('intended_course_id');
                return redirect()->to("/courses/view/{$courseId}");
            }

            // Default redirect
            return redirect()->to('/userDashboard');
        }

        // ❌ Login failed
        return redirect()->to('/login')->with('error', 'Invalid email or password');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
