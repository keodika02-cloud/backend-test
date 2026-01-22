<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mock Data for "No-code" Visual Experience
        // in real app, fetch from Attendance model
        $logs = [
            (object)['id' => 101, 'employee' => 'Nguyen Van A', 'time' => '08:00:05', 'date' => '2026-01-21', 'status' => 'ON_TIME', 'location' => 'Office HQ', 'avatar' => 'https://ui-avatars.com/api/?name=Nguyen+Van+A&background=random'],
            (object)['id' => 102, 'employee' => 'Tran Thi B', 'time' => '08:15:22', 'date' => '2026-01-21', 'status' => 'LATE', 'location' => 'Home', 'avatar' => 'https://ui-avatars.com/api/?name=Tran+Thi+B&background=random'],
            (object)['id' => 103, 'employee' => 'Le Van C', 'time' => '07:55:00', 'date' => '2026-01-21', 'status' => 'EARLY', 'location' => 'Site A', 'avatar' => 'https://ui-avatars.com/api/?name=Le+Van+C&background=random'],
            (object)['id' => 104, 'employee' => 'Pham Thi D', 'time' => '08:05:00', 'date' => '2026-01-21', 'status' => 'ON_TIME', 'location' => 'Office HQ', 'avatar' => 'https://ui-avatars.com/api/?name=Pham+Thi+D&background=random'],
            (object)['id' => 105, 'employee' => 'Hoang Van E', 'time' => '09:00:00', 'date' => '2026-01-21', 'status' => 'ABSENT', 'location' => '-', 'avatar' => 'https://ui-avatars.com/api/?name=Hoang+Van+E&background=random'],
        ];

        return view('admin.attendances.index', compact('logs'));
    }
}
