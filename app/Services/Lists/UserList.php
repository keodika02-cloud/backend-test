<?php

namespace App\Services\Lists;

use App\Models\User;

class UserList implements ListInterface
{
    public function get(array $params)
    {
        $query = User::query();
        $limit = $params['limit'] ?? 20;
        
        $data = $query->paginate($limit);
        
        return $data;
    }
}
