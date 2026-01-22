<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BootController extends Controller
{
    public function index(Request $request)
    {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        
        $defaultMenu = [
            [
                'id' => 'HOME',
                'screen' => 'home', 
                'name' => 'Trang chủ',
                'icon' => 'home'
            ]
        ];

        $menu = json_decode($settings['menu'] ?? '[]');
        if (empty($menu)) {
            $menu = $defaultMenu;
        }

        // Defaults to prevent mobile crash
        $ver = json_decode($settings['ver'] ?? '{}') ?: ['ios' => '1.0', 'android' => '1.0', 'force' => false];
        $theme = json_decode($settings['theme'] ?? '{}') ?: ['color' => '#007AFF']; // iOS Blue
        $review = json_decode($settings['review'] ?? '{}') ?: ['is' => false, 'hide' => []];

        $data = [
            'ver' => $ver,
            'theme' => $theme,
            'review' => $review,
            'menu' => $menu,
        ];

        return $this->success($data, 'Ready');
    }
}
