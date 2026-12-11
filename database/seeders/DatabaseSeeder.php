<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use App\Models\Season;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== الإعدادات =====
        $settings = [
            ['key' => 'farm_name', 'value' => 'مزرعتي', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'MRU', 'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => 'أوقية', 'group' => 'general'],
            ['key' => 'area_unit', 'value' => 'هكتار', 'group' => 'general'],
            ['key' => 'country', 'value' => 'موريتانيا', 'group' => 'general'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        // ===== الأدمن =====
        User::updateOrCreate(
            ['email' => 'admin@mazraa.local'],
            [
                'name' => 'المشرف',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // ===== 3 ملاك =====
        for ($i = 1; $i <= 3; $i++) {
            User::updateOrCreate(
                ['email' => "owner{$i}@mazraa.local"],
                [
                    'name' => "المالك {$i}",
                    'password' => Hash::make('owner1234'),
                    'role' => 'viewer',
                    'is_active' => true,
                ]
            );
        }

        // ===== موسم أول =====
        Season::updateOrCreate(
            ['name' => 'موسم 2025-2026'],
            [
                'start_date' => '2025-10-01',
                'end_date' => '2026-06-30',
                'status' => 'active',
            ]
        );

        // ===== فئات التأسيس والاستصلاح =====
        $capitalCategories = [
            'تسوية الأرض', 'شبكة الري', 'الآبار', 'المباني',
            'الكهرباء', 'الأسوار', 'المقاولون', 'معدات التأسيس', 'أخرى - تأسيس',
        ];
        foreach ($capitalCategories as $i => $name) {
            ExpenseCategory::updateOrCreate(
                ['name' => $name],
                ['type' => 'capital', 'sort_order' => $i, 'is_active' => true]
            );
        }

        // ===== فئات الموسم الزراعي =====
        $seasonCategories = [
            'بذور', 'أسمدة', 'مبيدات', 'علف', 'أجور عمال',
            'وقود', 'صيانة', 'نقل', 'مياه', 'أخرى - موسم',
        ];
        foreach ($seasonCategories as $i => $name) {
            ExpenseCategory::updateOrCreate(
                ['name' => $name],
                ['type' => 'season', 'sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command->info('✅ تم إنشاء: أدمن + 3 ملاك + موسم + 19 فئة مصروفات');
    }
}