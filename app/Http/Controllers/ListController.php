<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Lists\UserList;
use App\Services\Lists\AttendanceHistoryList;

class ListController extends Controller
{
    protected $lists = [
        'USERS' => UserList::class,
        'ATTENDANCES' => AttendanceHistoryList::class,
        // Generic fallback or specific lists
    ];

    public function index($code, Request $request)
    {
        $code = strtoupper($code);
        
        if (!isset($this->lists[$code])) {
            // Fallback to Dynamic AppList
            $list = \App\Models\AppList::where('code', $code)->first();
            
            if ($list) {
                // Return static items as paginator structure
                $data = collect($list->items ?? []);
                // Simple pagination for static array
                $page = $request->input('page', 1);
                $perPage = $request->input('limit', 20);
                $sliced = $data->slice(($page - 1) * $perPage, $perPage)->values();
                
                $meta = [
                    'current_page' => (int)$page,
                    'limit' => (int)$perPage,
                    'total_records' => $data->count(),
                    'total_pages' => ceil($data->count() / $perPage),
                    'has_next' => ($page * $perPage) < $data->count()
                ];
                
                return $this->success($sliced, 'Success', 200, $meta);
            }

            return $this->fail("List [$code] not found", 404);
        }

        $listClass = $this->lists[$code];
        $list = new $listClass();
        
        $paginator = $list->get($request->all());
        
        // Format paginator to spec meta
        $meta = [
            'current_page' => $paginator->currentPage(),
            'limit' => $paginator->perPage(),
            'total_records' => $paginator->total(),
            'total_pages' => $paginator->lastPage(),
            'has_next' => $paginator->hasMorePages()
        ];

        return $this->success($paginator->items(), 'Success', 200, $meta);
    }
}
