<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessOperationsRecord;
use App\Models\BusinessOperationsParty;
use App\Models\BusinessOperationsCash;
use App\Models\BusinessOperationsCrew;
use App\Models\BusinessOperationsSupply;
use App\Models\BusinessOperationsDiary;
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
                'name' => 'Goldenpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000923',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-operations.test'],
            [
                'name' => 'Amina Chowdhury Goldenpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000009231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-operations.test'],
            [
                'name' => 'Yusuf Ahmed Goldenpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000009232',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenpoint',
            'legal_name' => 'Goldenpoint Business Operations',
            'tagline' => 'Business Operations in Karachi',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '1023 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000923',
            'company_email' => 'hello@business-operations.test',
            'whatsapp' => '9200000923',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'GOLD-0923',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessOperationsRecord::query()->updateOrCreate(
            ['job_title' => 'Business Operations record 1 · Amina Chowdhury Goldenpoint · Goldenpoint'],
            [
                'job_title' => 'Business Operations record 1 · Amina Chowdhury Goldenpoint · Goldenpoint',
                'booked_for' => '2026-12-06 08:15:00',
                'charge_amt' => 3177.00,
                'location_name' => 'Amina Chowdhury Goldenpoint',
                'source_name' => 'Amina Chowdhury Goldenpoint',
                'sequence_no' => 25
            ]
        );
        BusinessOperationsRecord::query()->updateOrCreate(
            ['job_title' => 'Business Operations record 2 · Yusuf Ahmed Goldenpoint · Goldenpoint'],
            [
                'job_title' => 'Business Operations record 2 · Yusuf Ahmed Goldenpoint · Goldenpoint',
                'booked_for' => '2026-12-07 09:15:00',
                'charge_amt' => 3201.00,
                'location_name' => 'Yusuf Ahmed Goldenpoint',
                'source_name' => 'Yusuf Ahmed Goldenpoint',
                'sequence_no' => 30
            ]
        );
        BusinessOperationsRecord::query()->updateOrCreate(
            ['job_title' => 'Business Operations record 3 · Noor Chowdhury Goldenpoint · Goldenpoint'],
            [
                'job_title' => 'Business Operations record 3 · Noor Chowdhury Goldenpoint · Goldenpoint',
                'booked_for' => '2026-12-08 10:15:00',
                'charge_amt' => 3225.00,
                'location_name' => 'Noor Chowdhury Goldenpoint',
                'source_name' => 'Noor Chowdhury Goldenpoint',
                'sequence_no' => 35
            ]
        );
        BusinessOperationsRecord::query()->updateOrCreate(
            ['job_title' => 'Business Operations record 4 · Farid Ahmed Goldenpoint · Goldenpoint'],
            [
                'job_title' => 'Business Operations record 4 · Farid Ahmed Goldenpoint · Goldenpoint',
                'booked_for' => '2026-12-09 11:15:00',
                'charge_amt' => 3249.00,
                'location_name' => 'Farid Ahmed Goldenpoint',
                'source_name' => 'Farid Ahmed Goldenpoint',
                'sequence_no' => 40
            ]
        );
        BusinessOperationsParty::query()->updateOrCreate(
            ['account_name' => 'Business Operations party 1 · Hana Chowdhury Goldenpoint · Goldenpoint'],
            [
                'account_name' => 'Business Operations party 1 · Hana Chowdhury Goldenpoint · Goldenpoint',
                'phone_no' => 'Karachi Phone 1',
                'city_name' => 'Hana Chowdhury Goldenpoint',
                'account_note' => 'Business Operations party 1 · Hana Chowdhury Goldenpoint · Goldenpoint is a local business row for Goldenpoint in Karachi, Pakistan. The amount on this row is 3188.00 PKR. It belongs on the Accounts · Business Operations book and is not reused by another application.',
                'window_end' => '2026-12-06 08:15:00',
                'sequence_no' => 25
            ]
        );
        BusinessOperationsParty::query()->updateOrCreate(
            ['account_name' => 'Business Operations party 2 · Imran Ahmed Goldenpoint · Goldenpoint'],
            [
                'account_name' => 'Business Operations party 2 · Imran Ahmed Goldenpoint · Goldenpoint',
                'phone_no' => 'Karachi Phone 2',
                'city_name' => 'Imran Ahmed Goldenpoint',
                'account_note' => 'Business Operations party 2 · Imran Ahmed Goldenpoint · Goldenpoint is a local business row for Goldenpoint in Karachi, Pakistan. The amount on this row is 3212.00 PKR. It belongs on the Accounts · Business Operations book and is not reused by another application.',
                'window_end' => '2026-12-07 09:15:00',
                'sequence_no' => 30
            ]
        );
        BusinessOperationsParty::query()->updateOrCreate(
            ['account_name' => 'Business Operations party 3 · Sadia Chowdhury Goldenpoint · Goldenpoint'],
            [
                'account_name' => 'Business Operations party 3 · Sadia Chowdhury Goldenpoint · Goldenpoint',
                'phone_no' => 'Karachi Phone 3',
                'city_name' => 'Sadia Chowdhury Goldenpoint',
                'account_note' => 'Business Operations party 3 · Sadia Chowdhury Goldenpoint · Goldenpoint is a local business row for Goldenpoint in Karachi, Pakistan. The amount on this row is 3236.00 PKR. It belongs on the Accounts · Business Operations book and is not reused by another application.',
                'window_end' => '2026-12-08 10:15:00',
                'sequence_no' => 35
            ]
        );
        BusinessOperationsParty::query()->updateOrCreate(
            ['account_name' => 'Business Operations party 4 · Rahim Ahmed Goldenpoint · Goldenpoint'],
            [
                'account_name' => 'Business Operations party 4 · Rahim Ahmed Goldenpoint · Goldenpoint',
                'phone_no' => 'Karachi Phone 4',
                'city_name' => 'Rahim Ahmed Goldenpoint',
                'account_note' => 'Business Operations party 4 · Rahim Ahmed Goldenpoint · Goldenpoint is a local business row for Goldenpoint in Karachi, Pakistan. The amount on this row is 3260.00 PKR. It belongs on the Accounts · Business Operations book and is not reused by another application.',
                'window_end' => '2026-12-09 11:15:00',
                'sequence_no' => 40
            ]
        );
        BusinessOperationsCash::query()->updateOrCreate(
            ['reference_code' => 'Business Operations cash 1 · Lamia Chowdhury Goldenpoint · Goldenpoint'],
            [
                'reference_code' => 'Business Operations cash 1 · Lamia Chowdhury Goldenpoint · Goldenpoint',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Karachi Currency 1',
                'late_fee' => 3199.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        BusinessOperationsCash::query()->updateOrCreate(
            ['reference_code' => 'Business Operations cash 2 · Kabir Ahmed Goldenpoint · Goldenpoint'],
            [
                'reference_code' => 'Business Operations cash 2 · Kabir Ahmed Goldenpoint · Goldenpoint',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Karachi Currency 2',
                'late_fee' => 3223.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        BusinessOperationsCash::query()->updateOrCreate(
            ['reference_code' => 'Business Operations cash 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint'],
            [
                'reference_code' => 'Business Operations cash 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint',
                'chase_on' => '2026-12-08',
                'currency_code' => 'Karachi Currency 3',
                'late_fee' => 3247.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        BusinessOperationsCash::query()->updateOrCreate(
            ['reference_code' => 'Business Operations cash 4 · Tariq Ahmed Goldenpoint · Goldenpoint'],
            [
                'reference_code' => 'Business Operations cash 4 · Tariq Ahmed Goldenpoint · Goldenpoint',
                'chase_on' => '2026-12-09',
                'currency_code' => 'Karachi Currency 4',
                'late_fee' => 3271.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        BusinessOperationsCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Operations crew 1 · Amina Chowdhury Goldenpoint · Goldenpoint'],
            [
                'crew_name' => 'Business Operations crew 1 · Amina Chowdhury Goldenpoint · Goldenpoint',
                'role_title' => 'Karachi Role title 1',
                'shift_name' => 'open',
                'hourly_rate' => 3210.00,
                'review_on' => '2026-12-06',
                'overtime_ok' => true
            ]
        );
        BusinessOperationsCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Operations crew 2 · Yusuf Ahmed Goldenpoint · Goldenpoint'],
            [
                'crew_name' => 'Business Operations crew 2 · Yusuf Ahmed Goldenpoint · Goldenpoint',
                'role_title' => 'Karachi Role title 2',
                'shift_name' => 'mid',
                'hourly_rate' => 3234.00,
                'review_on' => '2026-12-07',
                'overtime_ok' => false
            ]
        );
        BusinessOperationsCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Operations crew 3 · Noor Chowdhury Goldenpoint · Goldenpoint'],
            [
                'crew_name' => 'Business Operations crew 3 · Noor Chowdhury Goldenpoint · Goldenpoint',
                'role_title' => 'Karachi Role title 3',
                'shift_name' => 'close',
                'hourly_rate' => 3258.00,
                'review_on' => '2026-12-08',
                'overtime_ok' => true
            ]
        );
        BusinessOperationsCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Operations crew 4 · Farid Ahmed Goldenpoint · Goldenpoint'],
            [
                'crew_name' => 'Business Operations crew 4 · Farid Ahmed Goldenpoint · Goldenpoint',
                'role_title' => 'Karachi Role title 4',
                'shift_name' => 'night',
                'hourly_rate' => 3282.00,
                'review_on' => '2026-12-09',
                'overtime_ok' => false
            ]
        );
        BusinessOperationsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Operations supply 1 · Hana Chowdhury Goldenpoint · Goldenpoint'],
            [
                'supplier_name' => 'Business Operations supply 1 · Hana Chowdhury Goldenpoint · Goldenpoint',
                'item_name' => 'Hana Chowdhury Goldenpoint',
                'sku_code' => 'Karachi Supplier SKU 1',
                'next_delivery' => '2026-12-06',
                'min_order' => 25,
                'quality_ok' => true
            ]
        );
        BusinessOperationsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Operations supply 2 · Imran Ahmed Goldenpoint · Goldenpoint'],
            [
                'supplier_name' => 'Business Operations supply 2 · Imran Ahmed Goldenpoint · Goldenpoint',
                'item_name' => 'Imran Ahmed Goldenpoint',
                'sku_code' => 'Karachi Supplier SKU 2',
                'next_delivery' => '2026-12-07',
                'min_order' => 30,
                'quality_ok' => false
            ]
        );
        BusinessOperationsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Operations supply 3 · Sadia Chowdhury Goldenpoint · Goldenpoint'],
            [
                'supplier_name' => 'Business Operations supply 3 · Sadia Chowdhury Goldenpoint · Goldenpoint',
                'item_name' => 'Sadia Chowdhury Goldenpoint',
                'sku_code' => 'Karachi Supplier SKU 3',
                'next_delivery' => '2026-12-08',
                'min_order' => 35,
                'quality_ok' => true
            ]
        );
        BusinessOperationsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Operations supply 4 · Rahim Ahmed Goldenpoint · Goldenpoint'],
            [
                'supplier_name' => 'Business Operations supply 4 · Rahim Ahmed Goldenpoint · Goldenpoint',
                'item_name' => 'Rahim Ahmed Goldenpoint',
                'sku_code' => 'Karachi Supplier SKU 4',
                'next_delivery' => '2026-12-09',
                'min_order' => 40,
                'quality_ok' => false
            ]
        );
        BusinessOperationsDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Operations diary 1 · Lamia Chowdhury Goldenpoint · Goldenpoint'],
            [
                'entry_title' => 'Business Operations diary 1 · Lamia Chowdhury Goldenpoint · Goldenpoint',
                'happened_on' => '2026-12-06',
                'owner_name' => 'Lamia Chowdhury Goldenpoint',
                'location_name' => 'Lamia Chowdhury Goldenpoint',
                'severity' => 'info',
                'witness_name' => 'Lamia Chowdhury Goldenpoint'
            ]
        );
        BusinessOperationsDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Operations diary 2 · Kabir Ahmed Goldenpoint · Goldenpoint'],
            [
                'entry_title' => 'Business Operations diary 2 · Kabir Ahmed Goldenpoint · Goldenpoint',
                'happened_on' => '2026-12-07',
                'owner_name' => 'Kabir Ahmed Goldenpoint',
                'location_name' => 'Kabir Ahmed Goldenpoint',
                'severity' => 'watch',
                'witness_name' => 'Kabir Ahmed Goldenpoint'
            ]
        );
        BusinessOperationsDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Operations diary 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint'],
            [
                'entry_title' => 'Business Operations diary 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint',
                'happened_on' => '2026-12-08',
                'owner_name' => 'Nusrat Chowdhury Goldenpoint',
                'location_name' => 'Nusrat Chowdhury Goldenpoint',
                'severity' => 'act',
                'witness_name' => 'Nusrat Chowdhury Goldenpoint'
            ]
        );
        BusinessOperationsDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Operations diary 4 · Tariq Ahmed Goldenpoint · Goldenpoint'],
            [
                'entry_title' => 'Business Operations diary 4 · Tariq Ahmed Goldenpoint · Goldenpoint',
                'happened_on' => '2026-12-09',
                'owner_name' => 'Tariq Ahmed Goldenpoint',
                'location_name' => 'Tariq Ahmed Goldenpoint',
                'severity' => 'stop',
                'witness_name' => 'Tariq Ahmed Goldenpoint'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-operations-open'],
            [
                'title' => 'How Goldenpoint opens Business Operations',
                'excerpt' => 'Goldenpoint keeps Business Operations on one screen so a local business team in Karachi can see jobs, stock, and cash together.',
                'body' => 'Goldenpoint in Karachi runs Business Operations from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-operations-monday'],
            [
                'title' => 'Business Operations Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Operations, then Money · Goldenpoint, then Diary · Goldenpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
