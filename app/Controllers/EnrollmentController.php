<?php
namespace App\Controllers;

use App\Models\EnrollmentModel;
use CodeIgniter\RESTful\ResourceController;

class EnrollmentController extends ResourceController
{
    protected $modelName = 'App\Models\EnrollmentModel';

    public function enroll()
    {
        $data = $this->request->getJSON(true);
        log_message('info', 'Enrollment request: ' . json_encode($data));

        $courseId = $data['courseId'] ?? null;
        $batchName = $data['batchName'] ?? null;
        $price = $data['price'] ?? null;
        $userId = $data['userId'] ?? $this->request->getVar('userId'); // Fallback to session user ID

        if (!$courseId || !$batchName || !$price || !$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required fields'
            ])->setStatusCode(400);
        }

        try {
            $this->model->insert([
                'user_id' => $userId,
                'course_id' => $courseId,
                'batch_name' => $batchName,
                'price' => $price,
                'enrolled_at' => date('Y-m-d H:i:s')
            ]);

            // Update session data
            $session = session();
            $enrollments = $session->get('enrollments') ?? [];
            $enrollments[] = [
                'user_id' => $userId,
                'course_id' => $courseId,
                'batch_name' => $batchName,
                'price' => $price,
                'enrolled_at' => date('Y-m-d H:i:s')
            ];
            $session->set('enrollments', $enrollments);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Successfully enrolled!'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Enrollment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error occurred'
            ])->setStatusCode(500);
        }
    }
}