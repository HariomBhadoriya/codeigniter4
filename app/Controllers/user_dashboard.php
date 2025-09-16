<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\VideoModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class User_dashboard extends BaseController
{
    protected $courseModel;
    protected $videoModel;
    protected $userModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->videoModel = new VideoModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login to access dashboard');
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Invalid user session');
        }

        $enrolledCourses = $this->courseModel->getCoursesByUser($userId);

        return view('user_dashboard', [
            'enrolledCourses' => $enrolledCourses,
            'user' => $user
        ]);
    }

    public function enroll($courseId)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login to enroll');
        }

        if (!is_numeric($courseId) || $courseId <= 0) {
            return redirect()->to('/userDashboard')->with('error', 'Invalid course ID');
        }

        $course = $this->courseModel->find($courseId);
        if (!$course) {
            return redirect()->to('/userDashboard')->with('error', 'Course not found');
        }

        $isEnrolled = $this->courseModel->isUserEnrolled($courseId, $userId);
        if ($isEnrolled) {
            return redirect()->to('/userDashboard')->with('error', 'Already enrolled in this course');
        }

        $result = $this->courseModel->enrollUser($courseId, $userId);
        $message = is_array($result) && isset($result['message']) ? $result['message'] : 'Enrollment failed';

        return redirect()->to('/userDashboard')->with(
            $result['success'] ? 'success' : 'error',
            $message
        );
    }

    public function viewCourse($course)
{
    $userId = session()->get('user_id');
    if (!$userId) {
        return redirect()->to('/login')->with('error', 'Please log in first.');
    }

    $videoModel = new \App\Models\VideoModel();

    // Fetch videos that belong to the selected tutorial
    $videos = $videoModel->where('tutorial', urldecode($course))
                         ->orderBy('created_date', 'DESC')
                         ->findAll();

    $data = [
        'title' => $course . ' Videos',
        'videos' => $videos,
        'course' => $course
    ];

    return view('user_videos', [
    'courseTitle' => urldecode($course), // instead of 'course' => ...
    'videos' => $videos
]);

}

}
