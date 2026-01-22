<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function sync(Request $request)
    {
        $logs = $request->input('logs', []);
        $synced = [];
        // TODO: Idempotency check with Redis (SETNX logic)
        
        foreach ($logs as $log) {
             $tid = $log['tid'] ?? null;
             if (!$tid) continue;

             // Idempotency: Check if exists
             $exists = \App\Models\Attendance::where('tid', $tid)->exists();
             if (!$exists) {
                 \App\Models\Attendance::create([
                     'tid' => $tid,
                     'user_id' => auth()->id() ?? 1,
                     'location' => $log['data']['lat'] ?? null . ',' . ($log['data']['lng'] ?? null),
                     // Map other fields
                 ]);
             }
             
             // Always return as synced if it exists or was created
             $synced[] = ['tid' => $tid, 'sid' => 200];
        }

        return $this->success([
            'synced' => $synced,
            'failed' => []
        ], 'Đồng bộ hoàn tất');
    }
}
