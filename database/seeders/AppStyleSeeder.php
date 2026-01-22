<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppStyleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('app_styles')->truncate();

        $styles = [
            // Containers
            ['code' => 'HEADER_CONTAINER', 'properties' => ['style' => 'px-6 pb-2 pt-4 flex justify-between items-center bg-slate-50']], // Removed island spacing
            ['code' => 'BODY_CONTAINER', 'properties' => ['style' => 'bg-slate-50 flex-1']],
            ['code' => 'SEARCH_CONTAINER', 'properties' => ['style' => 'px-6 py-4']],
            ['code' => 'KPI_CONTAINER', 'properties' => ['style' => 'px-6 flex gap-4 mb-8 overflow-x-auto pb-4 no-scrollbar snap-x']],
            ['code' => 'GRID_CONTAINER', 'properties' => ['style' => 'px-6 mb-8 flex justify-between flex-wrap']],
            ['code' => 'LIST_CONTAINER', 'properties' => ['style' => 'px-6 mb-6']],
            ['code' => 'FOOTER_CONTAINER', 'properties' => ['style' => 'bg-white/90 backdrop-blur-xl border-t border-slate-200/60 h-[85px] pb-5']],
            
            // Components
            ['code' => 'AVATAR_WRAPPER', 'properties' => ['style' => 'w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white font-bold text-sm shadow-md border-2 border-white']],
            ['code' => 'TEXT_GREETING_LABEL', 'properties' => ['style' => 'text-slate-500 text-[10px] font-bold uppercase tracking-wide']],
            ['code' => 'TEXT_GREETING_NAME', 'properties' => ['style' => 'text-lg font-bold text-slate-900']],
            ['code' => 'BTN_ICON_CIRCLE', 'properties' => ['style' => 'w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-slate-100 relative']],
            ['code' => 'INPUT_SEARCH', 'properties' => ['style' => 'flex items-center bg-white shadow-sm border border-slate-100 p-3 rounded-xl']],
            ['code' => 'TXT_SECTION_TITLE', 'properties' => ['style' => 'px-6 mb-4 text-lg font-bold text-slate-900']],
            ['code' => 'BTN_KPI_CARD', 'properties' => ['style' => 'min-w-[150px] bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between h-40 mr-4']],
        ];

        foreach ($styles as $style) {
            DB::table('app_styles')->insert(array_merge($style, [
                'properties' => json_encode($style['properties']),
                'created_at' => now(), 'updated_at' => now()
            ]));
        }
    }
}
