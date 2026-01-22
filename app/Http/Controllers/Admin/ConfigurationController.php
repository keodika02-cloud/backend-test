<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function index()
    {
        // Mock Config
        $config = (object)[
            'app_name' => 'SuperApp Enterprise',
            'maintenance_mode' => false,
            'api_version' => 'v1',
            'theme_color' => '#3b82f6',
            'enable_notifications' => true,
            'max_login_attempts' => 5
        ];

        return view('admin.configuration.index', compact('config'));
    }

    public function update(Request $request)
    {
        // Logic to save to DB or .env
        // For now just redirect back
        return redirect()->back()->with('success', 'System configuration updated successfully!');
    }
}
