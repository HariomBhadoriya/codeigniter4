<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\VideoModel;
use App\Models\BatchModel;

class Courses extends BaseController
{
    protected $courseModel;
    protected $videoModel;
    protected $batchModel;
    protected $session;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->videoModel = new VideoModel();
        $this->batchModel = new BatchModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $courses = $this->courseModel->findAll();
        $courseTitles = array_column($courses, 'title');
        $videos = $this->videoModel->getPremiumVideosByCourseTitles($courseTitles);

        $videoLookup = [];
        foreach ($videos as $video) {
            $videoLookup[$video['tutorial']][] = $video;
        }

        foreach ($courses as &$course) {
            $course['batches'] = $this->batchModel->where('course_id', $course['course_id'])->findAll();
            $course['videos'] = $videoLookup[$course['title']] ?? [];
            $course['thumbnail'] = !empty($course['videos']) ? base_url($course['videos'][0]['video_path']) : base_url('images/default_thumbnail.jpg');
        }

        return view('courses_view', ['courses' => $courses]);
    }

    public function enroll()
{
    if (!$this->request->isAJAX()) {
        return $this->respondWithMessage('Invalid request type.', 400);
    }

    $session = session();
    $data = $this->request->getJSON(true);

    $courseId = $data['courseId'] ?? null;
    $batchName = $data['batchName'] ?? null;
    $price = $data['price'] ?? null;
    $userId = $data['userId'] ?? null;

    log_message('debug', 'Enroll Request: ' . json_encode($data));

    // Check if user is authenticated
    if (!$session->get('user_id')) {
        // Store intended enrollment details in session
        $session->set('intended_enrollment', [
            'course_id' => $courseId,
            'batch_name' => $batchName,
            'price' => $price
        ]);
        return $this->respondWithMessage('Please log in to enroll.', 401, '/login');
    }

    // Validate input data
    if (!is_numeric($courseId) || empty($batchName) || !is_numeric($price) || !is_numeric($userId)) {
        return $this->respondWithMessage('Invalid data.', 400);
    }

    // Verify session user ID matches provided user ID
    if ((int)$session->get('user_id') !== (int)$userId) {
        return $this->respondWithMessage('Session mismatch.', 401, '/login');
    }

    // Validate batch and price
    $batch = $this->batchModel->where(['course_id' => $courseId, 'name' => $batchName])->first();
    if (!$batch || round($batch['price'], 2) != round($price, 2)) {
        return $this->respondWithMessage('Batch not found or price mismatch.', 400);
    }

    // Process enrollment
    $result = $this->courseModel->enrollUser($courseId, $userId, $batchName, $price);
    return $this->response->setJSON($result)->setStatusCode($result['success'] ? 200 : 400);
}
    private function respondWithMessage(string $message, int $status = 400, string $redirect = '')
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => $message,
            'redirect' => $redirect
        ])->setStatusCode($status);
    }
}
