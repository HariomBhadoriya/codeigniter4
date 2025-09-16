<?php
namespace App\Controllers;

use App\Models\VideoModel;

class Demo extends BaseController
{
    public function index()
    {
        $videoModel = new VideoModel();
        $videos = $videoModel->where('is_premium', 0)->findAll();
        
        return view('demos_view', ['videos' => $videos]);
    }
}
?>