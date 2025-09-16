<?php
namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table = 'courses';
    protected $primaryKey = 'course_id';
    protected $allowedFields = ['title', 'description', 'instructor', 'price', 'category', 'created_at', 'updated_at'];

    public function getCoursesByUser($userId)
    {
        if (!is_numeric($userId)) {
            log_message('error', 'Invalid userId for getCoursesByUser: ' . $userId);
            return [];
        }

        return $this->db->table('enrollments')
            ->select('courses.*, enrollments.batch_name, enrollments.price as enrollment_price, enrollments.enrolled_at')
            ->join('courses', 'courses.course_id = enrollments.course_id')
            ->where('enrollments.user_id', (int)$userId)
            ->get()
            ->getResultArray();
    }

    public function enrollUser($courseId, $userId, $batchName, $price)
    {
        log_message('debug', "EnrollUser: courseId=$courseId, userId=$userId, batch=$batchName, price=$price");

        if (!is_numeric($courseId) || !is_numeric($userId) || empty($batchName) || !is_numeric($price)) {
            log_message('error', 'Invalid inputs for enrollUser');
            return ['success' => false, 'message' => 'Invalid user, course, or batch details.'];
        }

        $existing = $this->db->table('enrollments')
            ->where(['user_id' => (int)$userId, 'course_id' => (int)$courseId, 'batch_name' => $batchName])
            ->get()
            ->getRow();

        if ($existing) {
            log_message('warning', "User $userId already enrolled in course $courseId, batch $batchName");
            return ['success' => false, 'message' => 'You are already enrolled in this course batch.'];
        }

        $this->db->transBegin();
        try {
            $data = [
                'user_id' => (int)$userId,
                'course_id' => (int)$courseId,
                'batch_name' => $batchName,
                'price' => (float)$price,
                'enrolled_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->db->table('enrollments')->insert($data);
            log_message('debug', 'Last query: ' . $this->db->getLastQuery());

            if ($result) {
                $this->db->transCommit();
                log_message('info', "User $userId enrolled in course $courseId, batch $batchName");
                return ['success' => true, 'message' => 'Successfully enrolled!'];
            }

            $this->db->transRollback();
            log_message('error', 'Failed to insert enrollment');
            return ['success' => false, 'message' => 'Enrollment failed. Try again.'];
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Enrollment exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Enrollment failed due to a server error.'];
        }
    }
    // File: app/Models/CourseModel.php

public function isUserEnrolled($courseId, $userId)
{
    return $this->db->table('enrollments')
        ->where('course_id', $courseId)
        ->where('user_id', $userId)
        ->countAllResults() > 0;
}

}