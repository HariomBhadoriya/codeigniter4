<?php

namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class EditAdmin extends BaseController
{
    protected $adminModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->adminModel = new AdminModel();
    }

    public function edit($id)
    {
        $data['admin'] = $this->adminModel->find($id);

        if (!$data['admin']) {
            return redirect()->to('/admin')->with('error', 'Admin not found');
        }

        $data['validation'] = \Config\Services::validation();
        return view('admin/edit', $data);
    }

    public function update($id)
    {
        $admin = $this->adminModel->find($id);

        if (!$admin) {
            return redirect()->to('/admin')->with('error', 'Admin not found');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email' => 'required|valid_email|is_unique[admin.email,id,' . $id . ']',
            'mobile' => 'required|min_length[10]|max_length[15]',
            'status' => 'required|in_list[active,inactive]'
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]|max_length[255]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'mobile' => $this->request->getPost('mobile'),
            'status' => $this->request->getPost('status')
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->adminModel->update($id, $data)) {
            return redirect()->to('/admin')->with('success', 'Admin updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update admin');
    }
}