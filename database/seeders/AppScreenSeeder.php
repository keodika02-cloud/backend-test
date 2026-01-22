<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppScreen;
use Illuminate\Support\Facades\DB;

class AppScreenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing
        DB::table('app_screens')->truncate();

        // Dashboard Screen
        AppScreen::create([
            'code' => 'DASHBOARD',
            'title' => 'Trang chủ',
            'layout' => json_encode([
                'safe_area_top' => true,
                'dynamic_island' => false, // REMOVED as requested
                'header' => [
                    'type' => 'container',
                    'style' => 'STYLE:HEADER_CONTAINER', // Reference
                    'components' => [
                        [
                            'type' => 'row',
                            'style' => 'flex items-center gap-3',
                            'action' => 'ACTION:NAV_PROFILE',
                            'children' => [
                                [
                                    'type' => 'avatar',
                                    'text' => '{{user.avatar_initials}}',
                                    'style' => 'STYLE:AVATAR_WRAPPER'
                                ],
                                [
                                    'type' => 'column',
                                    'children' => [
                                        ['type' => 'text', 'text' => 'Xin chào,', 'style' => 'STYLE:TEXT_GREETING_LABEL'],
                                        ['type' => 'text', 'text' => '{{user.name}}', 'style' => 'STYLE:TEXT_GREETING_NAME']
                                    ]
                                ]
                            ]
                        ],
                        [
                            'type' => 'button',
                            'icon' => 'Bell',
                            'action' => 'ACTION:NAV_NOTIFICATIONS',
                            'style' => 'STYLE:BTN_ICON_CIRCLE',
                            'badge' => true
                        ]
                    ]
                ],
                'body' => [
                    'style' => 'STYLE:BODY_CONTAINER',
                    'components' => [
                        // Search Bar
                        [
                            'type' => 'container',
                            'style' => 'STYLE:SEARCH_CONTAINER',
                            'children' => [
                                [
                                    'type' => 'searchitnput',
                                    'placeholder' => 'Tìm kiếm...',
                                    'style' => 'STYLE:INPUT_SEARCH'
                                ]
                            ]
                        ],
                        // KPI Widgets
                        [
                            'type' => 'horizontal_scroll',
                            'style' => 'STYLE:KPI_CONTAINER',
                            'items' => [
                                [
                                    'title' => 'Doanh thu ngày',
                                    'value' => '18.5tr',
                                    'trend' => '+12%',
                                    'icon' => 'TrendingUp',
                                    'color' => 'text-blue-600',
                                    'bg' => 'bg-blue-50'
                                ],
                                [
                                    'title' => 'Khách mới',
                                    'value' => '08',
                                    'trend' => 'Hôm nay',
                                    'icon' => 'Users',
                                    'color' => 'text-orange-600',
                                    'bg' => 'bg-orange-50'
                                ]
                            ]
                        ],
                        // Quick Actions
                        [
                            'type' => 'section_title',
                            'text' => 'Tác vụ nhanh',
                            'style' => 'STYLE:TXT_SECTION_TITLE'
                        ],
                        [
                            'type' => 'grid',
                            'columns' => 4,
                            'style' => 'STYLE:GRID_CONTAINER',
                            'items' => [
                                ['id' => 'checkin', 'label' => 'Chấm công', 'icon' => 'Clock', 'color' => 'bg-blue-500', 'action' => 'ACTION:ACT_CHECKIN'],
                                ['id' => 'quote', 'label' => 'Tạo Báo Giá', 'icon' => 'FileText', 'color' => 'bg-indigo-500', 'action' => 'ACTION:NAV_QUOTE'],
                                ['id' => 'customer', 'label' => 'Thêm Khách', 'icon' => 'Users', 'color' => 'bg-emerald-500', 'action' => 'ACTION:NAV_CUSTOMER'],
                                ['id' => 'service', 'label' => 'Sửa Chữa', 'icon' => 'Smartphone', 'color' => 'bg-orange-500', 'action' => 'ACTION:NAV_SERVICE'],
                            ]
                        ],
                        // Recent Activity
                        [
                            'type' => 'section_header',
                            'title' => 'Vừa cập nhật',
                            'actionText' => 'Xem tất cả',
                            'style' => 'px-6 mb-4 flex justify-between items-center'
                        ],
                        [
                            'type' => 'list',
                            'style' => 'STYLE:LIST_CONTAINER',
                            'items' => [
                                ['title' => 'Nguyễn Văn A', 'subtitle' => 'Mua PC Gaming i5-12400F', 'time' => '10:30', 'amount' => '+15.2tr', 'type' => 'sale'],
                                ['title' => 'Trần Thị B', 'subtitle' => 'Thay màn hình iPhone 13', 'time' => '09:15', 'amount' => '+2.5tr', 'type' => 'service'],
                                ['title' => 'Cty Xây Dựng 36', 'subtitle' => 'Yêu cầu báo giá Server', 'time' => '08:45', 'amount' => 'Chờ', 'type' => 'quote']
                            ]
                        ]
                    ]
                ],
                'footer' => [
                    'type' => 'bottom_nav',
                    'style' => 'STYLE:FOOTER_CONTAINER',
                    'items' => [
                        ['icon' => 'Home', 'label' => 'Trang chủ', 'active' => true, 'action' => 'ACTION:NAV_DASHBOARD'],
                        ['icon' => 'FileText', 'label' => 'Đơn hàng', 'active' => false, 'action' => 'ACTION:NAV_ORDERS'],
                        ['icon' => 'Plus', 'label' => '', 'isFab' => true, 'action' => 'ACTION:ACT_CHECKIN'],
                        ['icon' => 'Users', 'label' => 'Khách', 'active' => false, 'action' => 'ACTION:NAV_CUSTOMER'],
                        ['icon' => 'Settings', 'label' => 'Cài đặt', 'active' => false, 'action' => 'ACTION:NAV_SETTINGS'],
                    ]
                ]
            ])
        ]);
    }
}
