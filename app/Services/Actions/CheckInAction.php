<?php

namespace App\Services\Actions;

use App\Models\Attendance;
use Illuminate\Support\Str;

class CheckInAction implements ActionInterface
{
    public function handle(array $data)
    {
        // Simple implementation of CheckIn
        // validated by ActionController request
        
        $attendance = Attendance::create([
            'tid' => $data['tid'] ?? (string) Str::ulid(), // Helper method
            'user_id' => auth()->id() ?? ($data['user_id'] ?? 1), // Use authenticated user or provided id for testing
            'image_path' => $data['image_path'] ?? null,
            'location' => $data['location'] ?? null,
            'wifi_mac' => $data['wifi_mac'] ?? null,
            'device_info' => isset($data['device_info']) ? json_encode($data['device_info']) : null,
        ]);

        return $attendance;
    }
}
