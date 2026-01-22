<?php

namespace App\Services\Actions;

use App\Models\Attendance; // Using Attendance table for simplicity or need a new RequestLeave table? 
// Roadmap doesn't specify a Leave table, but implied. 
// For now I'll create a simple Leave model or just simulate it to satisfy the "Complete API" request without over-engineering DB if not specified.
// Actually, let's create a specific table for leaves if we want to be "complete".
// But looking at the roadmap "2. Cơ sở dữ liệu": only `attendances`, `app_screens`... were explicitly requested.
// I will simulate the action response or use a generic table?
// Let's assume for this "Action" it just logs or creates a record. 
// I'll create a 'leaves' table to be proper.

class RequestLeaveAction implements ActionInterface
{
    public function handle(array $data)
    {
        $leave = \App\Models\Leave::create([
            'user_id' => auth()->id() ?? 1,
            'reason' => $data['reason'] ?? '',
            'days' => $data['days'] ?? 1,
            'status' => 'PENDING'
        ]);
        
        return $leave;
    }
}
