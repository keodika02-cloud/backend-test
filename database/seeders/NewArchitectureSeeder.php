<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewArchitectureSeeder extends Seeder
{
    public function run()
    {
        // 1. Clear old data (as requested "xóa hết giao diện cũ")
        DB::table('app_screens')->truncate();
        
        // 2. Ensure Styles exist (Atomic styles)
        $styles = [
            // Containers
            'container_main' => json_encode(['style' => 'flex-1 bg-slate-50']),
            'container_header' => json_encode(['style' => 'px-6 pt-12 pb-6 bg-white shadow-sm mb-4']),
            'container_card' => json_encode(['style' => 'mx-4 p-4 bg-white rounded-2xl shadow-sm mb-4']),
            'container_row' => json_encode(['style' => 'flex flex-row items-center justify-between']),
            
            // Text
            'text_h1' => json_encode(['style' => 'text-2xl font-bold text-slate-800']),
            'text_p' => json_encode(['style' => 'text-sm text-slate-500']),
            'text_label' => json_encode(['style' => 'text-xs font-bold text-slate-400 uppercase tracking-wider']),
            
            // Buttons
            'btn_primary' => json_encode(['style' => 'bg-blue-600 px-6 py-3 rounded-xl shadow-lg shadow-blue-200']),
            'btn_text_white' => json_encode(['style' => 'text-white font-bold text-center']),
        ];

        foreach ($styles as $code => $props) {
            DB::table('app_styles')->updateOrInsert(['code' => $code], ['properties' => $props]);
        }

        // 3. Ensure Actions exist
        $actions = [
            'act_checkin' => json_encode(['type' => 'NAVIGATE', 'target' => 'CheckInScreen']),
            'act_alert' => json_encode(['type' => 'NATIVE_ACTION', 'command' => 'SHOW_ALERT', 'params' => ['title' => 'Hello']]),
        ];

        foreach ($actions as $code => $def) {
            DB::table('app_actions')->updateOrInsert(['code' => $code], ['definition' => $def]);
        }

        // 4. Create Screen with NEW Atomic Structure
        $homeLayout = [
            'type' => 'CONTAINER',
            'style_code' => 'container_main',
            'children' => [
                // Header
                [
                    'type' => 'CONTAINER',
                    'style_code' => 'container_header',
                    'children' => [
                        [
                            'type' => 'ROW',
                            'style_code' => 'container_row',
                            'children' => [
                                [
                                    'type' => 'COLUMN',
                                    'children' => [
                                        ['type' => 'TEXT', 'value' => 'Good Morning,', 'style_code' => 'text_p'],
                                        ['type' => 'TEXT', 'value' => 'Hoan Developer', 'style_code' => 'text_h1'],
                                    ]
                                ],
                                ['type' => 'IMAGE', 'value' => 'https://ui-avatars.com/api/?name=Hoan+C&background=0D8ABC&color=fff', 'style' => 'w-12 h-12 rounded-full']
                            ]
                        ]
                    ]
                ],
                // Body Card
                [
                    'type' => 'CONTAINER',
                    'style_code' => 'container_card',
                    'children' => [
                        ['type' => 'TEXT', 'value' => 'QUICK ACTIONS', 'style_code' => 'text_label'],
                        [
                            'type' => 'ROW',
                            'style' => 'mt-4 gap-4',
                            'children' => [
                                [
                                    'type' => 'BUTTON',
                                    'style_code' => 'btn_primary',
                                    'action_code' => 'act_checkin',
                                    'children' => [
                                        ['type' => 'TEXT', 'value' => 'Check In Now', 'style_code' => 'btn_text_white']
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        DB::table('app_screens')->insert([
            'code' => 'HOME',
            'title' => 'Home Screen',
            'layout' => json_encode($homeLayout),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Also create a Dashboard screen for Admin comparison
        DB::table('app_screens')->insert([
            'code' => 'DASHBOARD',
            'title' => 'Admin Dashboard',
            'layout' => json_encode($homeLayout), // Same layout roughly
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
