<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\VideoModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;

class Superadmin extends Controller
{
    protected $adminModel;
    protected $videoModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->videoModel = new VideoModel();
    }

    public function index()
    {
        $data = [
            'view' => 'dashboard',
            'admins' => $this->adminModel->findAll(),
        ];
        return view('superadmin_view', $data);
    }

   public function editAdmin($id)
{
    $admin = $this->adminModel->find($id);

    if (!$admin) {
        return redirect()->to('/superadmin')->with('error', 'Admin not found.');
    }

    if ($this->request->getMethod() === 'POST') {

    
        $data = $this->request->getPost([
            'username', 'email', 'mobile', 'subscriber', 'status', 'password'
        ]);

        // Handle password: don't overwrite with blank
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $this->adminModel->update($id, $data);
        return redirect()->to('/superadmin')->with('success', 'Admin updated successfully.');
    }

    return view('superadmin_view', [
        'view' => 'edit_admin',
        'admin' => $admin,
        'errors' => []
    ]);
}


    public function removeAdmin($id)
    {
        $admin = $this->adminModel->find($id);
        if (!$admin) {
            return redirect()->to('/superadmin')->with('error', 'Admin not found.');
        }

        if ($this->adminModel->countAll() <= 1 || $admin['role'] === 'superadmin') {
            return redirect()->to('/superadmin')->with('error', 'Cannot delete last admin or superadmin.');
        }

        $this->adminModel->delete($id);
        return redirect()->to('/superadmin')->with('success', 'Admin deleted successfully.');
    }

    public function viewAdminVideos($adminId)
    {
        $admin = $this->adminModel->find($adminId);
        if (!$admin) {
            return redirect()->to('/superadmin')->with('error', 'Admin not found.');
        }

        $videos = $this->videoModel->where('uploaded_by', $adminId)->paginate(10);
        return view('superadmin_view', [
            'view'   => 'tutorials',
            'admin'  => $admin,
            'videos' => $videos,
            'pager'  => $this->videoModel->pager,
        ]);
    }

    public function editVideo($id)
    {
        $video = $this->videoModel->find($id);
        if (!$video) {
            return redirect()->to('/superadmin')->with('error', 'Video not found.');
        }

        return view('superadmin_view', [
            'view' => 'edit_video',
            'video' => $video,
            'errors' => []
        ]);
    }

    public function updateVideo($id)
    {
        $video = $this->videoModel->find($id);
        if (!$video) {
            return redirect()->to('/superadmin')->with('error', 'Video not found.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'status' => 'required|in_list[Active,Inactive]',
        ];

        if (!$this->validate($rules)) {
            return view('superadmin_view', [
                'view' => 'edit_video',
                'video' => $video,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'title'  => $this->request->getPost('title'),
            'status' => $this->request->getPost('status'),
        ];

        $this->videoModel->update($id, $data);
        return redirect()->to('/superadmin/viewAdminVideos/' . $video['uploaded_by'])->with('success', 'Video updated.');
    }

    public function deleteVideo($id)
    {
        $video = $this->videoModel->find($id);
        if (!$video) {
            return redirect()->to('/superadmin')->with('error', 'Video not found.');
        }

        if (!empty($video['video_path']) && file_exists(FCPATH . $video['video_path'])) {
            unlink(FCPATH . $video['video_path']);
        }

        $this->videoModel->delete($id);
        return redirect()->to('/superadmin/viewAdminVideos/' . $video['uploaded_by'])->with('success', 'Video deleted.');
    }
}
