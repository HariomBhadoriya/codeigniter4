<?php

namespace App\Models;

use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table = 'videos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
    'course_id',         // ✅ Add this
    'title',
    'description',
    'video_path',
    'uploaded_by',
    'status',
    'is_premium',
    'duration',
    'views',
    'tutorial'           // tutorial is optional now
];


    protected $useTimestamps = true;
    protected $createdField  = 'created_date';
    protected $updatedField  = 'updated_date';

    /**
     * Get all premium videos filtered by a list of course titles (tutorial names).
     *
     * @param array $courseTitles
     * @return array
     */
    public function getPremiumVideosByCourseTitles(array $courseTitles): array
    {
        if (empty($courseTitles)) {
            return []; // Return empty result if no course titles provided
        }

        return $this->whereIn('tutorial', $courseTitles)
                    ->where('is_premium', 1)
                    ->orderBy('created_date', 'DESC')
                    ->findAll();
    }
}
