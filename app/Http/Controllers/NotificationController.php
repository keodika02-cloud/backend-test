<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->input('limit', 20);
        $query = \App\Models\Notification::where('user_id', $request->user()->id)->orWhereNull('user_id');
        
        $paginator = $query->paginate($limit);

        $meta = [
            'total_records' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'limit' => $paginator->perPage()
        ];

        return $this->success($paginator->items(), 'Success', 200, $meta);
    }
}
