<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailMarketingPlannerRecord;
use App\Models\RetailMarketingPlannerParty;
use App\Models\RetailMarketingPlannerCash;
use App\Models\RetailMarketingPlannerCrew;
use App\Models\RetailMarketingPlannerSupply;
use App\Models\RetailMarketingPlannerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Marrowlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000039',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-marketing-planner.test'],
            [
                'name' => 'Hana Wong Marrowlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000000391',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-marketing-planner.test'],
            [
                'name' => 'Kenji Chen Marrowlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000000392',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowlane',
            'legal_name' => 'Marrowlane Retail Marketing Planner',
            'tagline' => 'Retail Marketing Planner in Singapore',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '139 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000039',
            'company_email' => 'hello@retail-marketing-planner.test',
            'whatsapp' => '6500000039',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'MARR-0039',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailMarketingPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Marketing Planner record 1 · Hana Wong · Marrowlane'],
            [
                'counter_name' => 'Retail Marketing Planner record 1 · Hana Wong · Marrowlane',
                'sku_code' => 'Singapore SKU 1',
                'aisle_code' => 'Singapore Aisle 1',
                'sold_on' => '2026-12-13',
                'priority_band' => 'low',
                'window_end' => '2026-12-13 08:15:00'
            ]
        );
        RetailMarketingPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Marketing Planner record 2 · Kenji Chen · Marrowlane'],
            [
                'counter_name' => 'Retail Marketing Planner record 2 · Kenji Chen · Marrowlane',
                'sku_code' => 'Singapore SKU 2',
                'aisle_code' => 'Singapore Aisle 2',
                'sold_on' => '2026-12-14',
                'priority_band' => 'normal',
                'window_end' => '2026-12-14 09:15:00'
            ]
        );
        RetailMarketingPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Marketing Planner record 3 · Mei Wong · Marrowlane'],
            [
                'counter_name' => 'Retail Marketing Planner record 3 · Mei Wong · Marrowlane',
                'sku_code' => 'Singapore SKU 3',
                'aisle_code' => 'Singapore Aisle 3',
                'sold_on' => '2026-12-15',
                'priority_band' => 'high',
                'window_end' => '2026-12-15 10:15:00'
            ]
        );
        RetailMarketingPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Marketing Planner record 4 · Sora Chen · Marrowlane'],
            [
                'counter_name' => 'Retail Marketing Planner record 4 · Sora Chen · Marrowlane',
                'sku_code' => 'Singapore SKU 4',
                'aisle_code' => 'Singapore Aisle 4',
                'sold_on' => '2026-12-16',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-16 11:15:00'
            ]
        );
        RetailMarketingPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Marketing Planner party 1 · Minh Wong · Marrowlane'],
            [
                'shopper_name' => 'Retail Marketing Planner party 1 · Minh Wong · Marrowlane',
                'loyalty_code' => 'Singapore Loyalty code 1',
                'visit_count' => 41,
                'preferred_aisle' => 'Singapore Preferred aisle 1',
                'reference_code' => 'Singapore Reference 1',
                'quantity_count' => 41
            ]
        );
        RetailMarketingPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Marketing Planner party 2 · Aya Chen · Marrowlane'],
            [
                'shopper_name' => 'Retail Marketing Planner party 2 · Aya Chen · Marrowlane',
                'loyalty_code' => 'Singapore Loyalty code 2',
                'visit_count' => 46,
                'preferred_aisle' => 'Singapore Preferred aisle 2',
                'reference_code' => 'Singapore Reference 2',
                'quantity_count' => 46
            ]
        );
        RetailMarketingPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Marketing Planner party 3 · Wei Wong · Marrowlane'],
            [
                'shopper_name' => 'Retail Marketing Planner party 3 · Wei Wong · Marrowlane',
                'loyalty_code' => 'Singapore Loyalty code 3',
                'visit_count' => 51,
                'preferred_aisle' => 'Singapore Preferred aisle 3',
                'reference_code' => 'Singapore Reference 3',
                'quantity_count' => 51
            ]
        );
        RetailMarketingPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Marketing Planner party 4 · Haruto Chen · Marrowlane'],
            [
                'shopper_name' => 'Retail Marketing Planner party 4 · Haruto Chen · Marrowlane',
                'loyalty_code' => 'Singapore Loyalty code 4',
                'visit_count' => 56,
                'preferred_aisle' => 'Singapore Preferred aisle 4',
                'reference_code' => 'Singapore Reference 4',
                'quantity_count' => 56
            ]
        );
        RetailMarketingPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Marketing Planner cash 1 · Linh Wong · Marrowlane'],
            [
                'money_title' => 'Retail Marketing Planner cash 1 · Linh Wong · Marrowlane',
                'payer_name' => 'Linh Wong',
                'method_name' => 'cash',
                'reference_code' => 'Singapore Reference 1',
                'late_fee' => 803.00,
                'approved_flag' => true
            ]
        );
        RetailMarketingPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Marketing Planner cash 2 · Jiwoo Chen · Marrowlane'],
            [
                'money_title' => 'Retail Marketing Planner cash 2 · Jiwoo Chen · Marrowlane',
                'payer_name' => 'Jiwoo Chen',
                'method_name' => 'card',
                'reference_code' => 'Singapore Reference 2',
                'late_fee' => 827.00,
                'approved_flag' => false
            ]
        );
        RetailMarketingPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Marketing Planner cash 3 · An Wong · Marrowlane'],
            [
                'money_title' => 'Retail Marketing Planner cash 3 · An Wong · Marrowlane',
                'payer_name' => 'An Wong',
                'method_name' => 'transfer',
                'reference_code' => 'Singapore Reference 3',
                'late_fee' => 851.00,
                'approved_flag' => true
            ]
        );
        RetailMarketingPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Marketing Planner cash 4 · Riku Chen · Marrowlane'],
            [
                'money_title' => 'Retail Marketing Planner cash 4 · Riku Chen · Marrowlane',
                'payer_name' => 'Riku Chen',
                'method_name' => 'credit',
                'reference_code' => 'Singapore Reference 4',
                'late_fee' => 875.00,
                'approved_flag' => false
            ]
        );
        RetailMarketingPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Marketing Planner crew 1 · Hana Wong Marrowlane · Marrowlane'],
            [
                'crew_name' => 'Retail Marketing Planner crew 1 · Hana Wong Marrowlane · Marrowlane',
                'shift_name' => 'open',
                'hourly_rate' => 814.00,
                'phone_no' => 'Singapore Phone 1',
                'skill_name' => 'Hana Wong Marrowlane',
                'emergency_name' => 'Hana Wong Marrowlane'
            ]
        );
        RetailMarketingPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Marketing Planner crew 2 · Kenji Chen Marrowlane · Marrowlane'],
            [
                'crew_name' => 'Retail Marketing Planner crew 2 · Kenji Chen Marrowlane · Marrowlane',
                'shift_name' => 'mid',
                'hourly_rate' => 838.00,
                'phone_no' => 'Singapore Phone 2',
                'skill_name' => 'Kenji Chen Marrowlane',
                'emergency_name' => 'Kenji Chen Marrowlane'
            ]
        );
        RetailMarketingPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Marketing Planner crew 3 · Mei Wong Marrowlane · Marrowlane'],
            [
                'crew_name' => 'Retail Marketing Planner crew 3 · Mei Wong Marrowlane · Marrowlane',
                'shift_name' => 'close',
                'hourly_rate' => 862.00,
                'phone_no' => 'Singapore Phone 3',
                'skill_name' => 'Mei Wong Marrowlane',
                'emergency_name' => 'Mei Wong Marrowlane'
            ]
        );
        RetailMarketingPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Marketing Planner crew 4 · Sora Chen Marrowlane · Marrowlane'],
            [
                'crew_name' => 'Retail Marketing Planner crew 4 · Sora Chen Marrowlane · Marrowlane',
                'shift_name' => 'night',
                'hourly_rate' => 886.00,
                'phone_no' => 'Singapore Phone 4',
                'skill_name' => 'Sora Chen Marrowlane',
                'emergency_name' => 'Sora Chen Marrowlane'
            ]
        );
        RetailMarketingPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Marketing Planner supply 1 · Minh Wong Marrowlane · Marrowlane'],
            [
                'supplier_name' => 'Retail Marketing Planner supply 1 · Minh Wong Marrowlane · Marrowlane',
                'sku_code' => 'Singapore Supplier SKU 1',
                'pack_qty' => 41,
                'contact_name' => 'Minh Wong Marrowlane',
                'min_order' => 41,
                'currency_code' => 'Singapore Currency 1'
            ]
        );
        RetailMarketingPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Marketing Planner supply 2 · Aya Chen Marrowlane · Marrowlane'],
            [
                'supplier_name' => 'Retail Marketing Planner supply 2 · Aya Chen Marrowlane · Marrowlane',
                'sku_code' => 'Singapore Supplier SKU 2',
                'pack_qty' => 46,
                'contact_name' => 'Aya Chen Marrowlane',
                'min_order' => 46,
                'currency_code' => 'Singapore Currency 2'
            ]
        );
        RetailMarketingPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Marketing Planner supply 3 · Wei Wong Marrowlane · Marrowlane'],
            [
                'supplier_name' => 'Retail Marketing Planner supply 3 · Wei Wong Marrowlane · Marrowlane',
                'sku_code' => 'Singapore Supplier SKU 3',
                'pack_qty' => 51,
                'contact_name' => 'Wei Wong Marrowlane',
                'min_order' => 51,
                'currency_code' => 'Singapore Currency 3'
            ]
        );
        RetailMarketingPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Marketing Planner supply 4 · Haruto Chen Marrowlane · Marrowlane'],
            [
                'supplier_name' => 'Retail Marketing Planner supply 4 · Haruto Chen Marrowlane · Marrowlane',
                'sku_code' => 'Singapore Supplier SKU 4',
                'pack_qty' => 56,
                'contact_name' => 'Haruto Chen Marrowlane',
                'min_order' => 56,
                'currency_code' => 'Singapore Currency 4'
            ]
        );
        RetailMarketingPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Marketing Planner diary 1 · Linh Wong Marrowlane · Marrowlane'],
            [
                'entry_title' => 'Retail Marketing Planner diary 1 · Linh Wong Marrowlane · Marrowlane',
                'happened_at' => '2026-12-13 08:15:00',
                'location_name' => 'Linh Wong Marrowlane',
                'closed_flag' => true,
                'next_step' => 'Singapore Next step 1',
                'diary_note' => 'Retail Marketing Planner diary 1 · Linh Wong Marrowlane · Marrowlane is a retail row for Marrowlane in Singapore, Singapore. The amount on this row is 836.00 SGD. It belongs on the Diary · Marrowlane book and is not reused by another application.'
            ]
        );
        RetailMarketingPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Marketing Planner diary 2 · Jiwoo Chen Marrowlane · Marrowlane'],
            [
                'entry_title' => 'Retail Marketing Planner diary 2 · Jiwoo Chen Marrowlane · Marrowlane',
                'happened_at' => '2026-12-14 09:15:00',
                'location_name' => 'Jiwoo Chen Marrowlane',
                'closed_flag' => false,
                'next_step' => 'Singapore Next step 2',
                'diary_note' => 'Retail Marketing Planner diary 2 · Jiwoo Chen Marrowlane · Marrowlane is a retail row for Marrowlane in Singapore, Singapore. The amount on this row is 860.00 SGD. It belongs on the Diary · Marrowlane book and is not reused by another application.'
            ]
        );
        RetailMarketingPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Marketing Planner diary 3 · An Wong Marrowlane · Marrowlane'],
            [
                'entry_title' => 'Retail Marketing Planner diary 3 · An Wong Marrowlane · Marrowlane',
                'happened_at' => '2026-12-15 10:15:00',
                'location_name' => 'An Wong Marrowlane',
                'closed_flag' => true,
                'next_step' => 'Singapore Next step 3',
                'diary_note' => 'Retail Marketing Planner diary 3 · An Wong Marrowlane · Marrowlane is a retail row for Marrowlane in Singapore, Singapore. The amount on this row is 884.00 SGD. It belongs on the Diary · Marrowlane book and is not reused by another application.'
            ]
        );
        RetailMarketingPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Marketing Planner diary 4 · Riku Chen Marrowlane · Marrowlane'],
            [
                'entry_title' => 'Retail Marketing Planner diary 4 · Riku Chen Marrowlane · Marrowlane',
                'happened_at' => '2026-12-16 11:15:00',
                'location_name' => 'Riku Chen Marrowlane',
                'closed_flag' => false,
                'next_step' => 'Singapore Next step 4',
                'diary_note' => 'Retail Marketing Planner diary 4 · Riku Chen Marrowlane · Marrowlane is a retail row for Marrowlane in Singapore, Singapore. The amount on this row is 908.00 SGD. It belongs on the Diary · Marrowlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-marketing-planner-open'],
            [
                'title' => 'How Marrowlane opens Retail Marketing Planner',
                'excerpt' => 'Marrowlane\'s Retail Marketing Planner is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Marrowlane in Singapore runs Retail Marketing Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-marketing-planner-monday'],
            [
                'title' => 'Retail Marketing Planner Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Marketing Planner, then Money · Marrowlane, then Diary · Marrowlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
