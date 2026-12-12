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
        // Seed defaults only when missing. Deployments must never overwrite
        // settings, season dates, category states, or user passwords.
        $settings = [
            ['key' => 'farm_name', 'value' => 'مزرعتي', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'MRU', 'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => 'أوقية', 'group' => 'general'],
            ['key' => 'area_unit', 'value' => 'هكتار', 'group' => 'general'],
            ['key' => 'country', 'value' => 'موريتانيا', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }

        // Never create predictable demo accounts in production.
        // Configure MAZRAA_ADMIN_EMAIL and MAZRAA_ADMIN_PASSWORD in the host
        // when a production administrator must be provisioned.
        if (app()->environment('production')) {
            $adminEmail = env('MAZRAA_ADMIN_EMAIL');
            $adminPassword = env('MAZRAA_ADMIN_PASSWORD');

            if (filled($adminEmail) && filled($adminPassword)) {
                User::firstOrCreate(
                    ['email' => $adminEmail],
                    [
                        'name' => env('MAZRAA_ADMIN_NAME', 'المشرف'),
                        'password' => Hash::make($adminPassword),
                        'role' => 'admin',
                        'is_active' => true,
                    ]
                );
            }
        } else {
            User::firstOrCreate(
                ['email' => 'admin@mazraa.local'],
                [
                    'name' => 'المشرف',
                    'password' => Hash::make('admin1234'),
                    'role' => 'admin',
                    'is_active' => true,
                ]
            );

            for ($i = 1; $i <= 3; $i++) {
                User::firstOrCreate(
                    ['email' => "owner{$i}@mazraa.local"],
                    [
                        'name' => "المالك {$i}",
                        'password' => Hash::make('owner1234'),
                        'role' => 'viewer',
                        'is_active' => true,
                    ]
                );
            }
        }

        Season::firstOrCreate(
            ['name' => 'موسم 2025-2026'],
            [
                'start_date' => '2025-10-01',
                'end_date' => '2026-06-30',
                'status' => 'active',
            ]
        );

        $capitalCategories = [
            'تسوية الأرض', 'شبكة الري', 'الآبار', 'المباني',
            'الكهرباء', 'الأسوار', 'المقاولون', 'معدات التأسيس', 'أخرى - تأسيس',
        ];

        foreach ($capitalCategories as $i => $name) {
            ExpenseCategory::firstOrCreate(
                ['name' => $name],
                ['type' => 'capital', 'sort_order' => $i, 'is_active' => true]
            );
        }

        $seasonCategories = [
            'بذور', 'أسمدة', 'مبيدات', 'علف', 'أجور عمال',
            'وقود', 'صيانة', 'نقل', 'مياه', 'أخرى - موسم',
        ];

        foreach ($seasonCategories as $i => $name) {
            ExpenseCategory::firstOrCreate(
                ['name' => $name],
                ['type' => 'season', 'sort_order' => $i, 'is_active' => true]
            );
        }

        $this->command?->info('تم التحقق من الإعدادات الافتراضية دون استبدال البيانات الحالية.');
    }
}
