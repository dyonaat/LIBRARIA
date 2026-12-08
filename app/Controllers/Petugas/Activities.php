<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\ActivityLog;

class Activities extends BaseController
{
    protected $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLog();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        // Mengambil aktivitas milik Petugas yang sedang login
        $activities = $this->activityLogModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('petugas/activities/index', [
            'title'       => 'Aktivitas Saya',
            'activities'  => $activities,
            'activeMenu'  => 'activities',
        ]);
    }
}
