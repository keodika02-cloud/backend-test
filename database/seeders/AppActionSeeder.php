<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppActionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('app_actions')->truncate();

        $actions = [
            ['code' => 'NAV_PROFILE', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'profile'])],
            ['code' => 'NAV_NOTIFICATIONS', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'notifications'])],
            ['code' => 'ACT_CHECKIN', 'definition' => json_encode(['type' => 'NATIVE_ACTION', 'command' => 'CHECK_IN'])],
            ['code' => 'NAV_QUOTE', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'quote'])],
            ['code' => 'NAV_CUSTOMER', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'customer'])],
            ['code' => 'NAV_SERVICE', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'service'])],
            
            // Bottom Nav
            ['code' => 'NAV_DASHBOARD', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'dashboard'])],
            ['code' => 'NAV_ORDERS', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'orders'])],
            ['code' => 'NAV_SETTINGS', 'definition' => json_encode(['type' => 'NAVIGATE', 'target' => 'settings'])],
        ];

        foreach ($actions as $action) {
            DB::table('app_actions')->insert(array_merge($action, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
