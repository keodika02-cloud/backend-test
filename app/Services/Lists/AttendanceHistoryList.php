<?php

namespace App\Services\Lists;

use App\Models\Attendance;

class AttendanceHistoryList implements ListInterface
{
    public function get(array $params)
    {
        $query = Attendance::query()->where('user_id', auth()->id() ?? 1)->orderByDesc('created_at');
        $limit = $params['limit'] ?? 20;
        
        $data = $query->paginate($limit);
        
        return $data;
    }
}
