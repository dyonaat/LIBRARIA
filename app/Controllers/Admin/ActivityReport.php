<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ActivityReport extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $builder = $db->table('activity_logs')
            ->select('activity_logs.*, users.name AS user_name')
            ->join('users', 'users.id = activity_logs.user_id', 'left');

        if ($startDate) {
            $builder->where(
                'activity_logs.created_at >=',
                $startDate . ' 00:00:00'
            );
        }

        if ($endDate) {
            $builder->where(
                'activity_logs.created_at <=',
                $endDate . ' 23:59:59'
            );
        }

        $activities = $builder
            ->orderBy('activity_logs.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/reports/activities', [
            'title'      => 'Laporan Activity Logs',
            'activities' => $activities,
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'activeMenu' => 'activities',
        ]);
    }
}