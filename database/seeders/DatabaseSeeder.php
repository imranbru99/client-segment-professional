<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientSegmentProfessionalRecord;
use App\Models\ClientSegmentProfessionalParty;
use App\Models\ClientSegmentProfessionalCash;
use App\Models\ClientSegmentProfessionalCrew;
use App\Models\ClientSegmentProfessionalSupply;
use App\Models\ClientSegmentProfessionalDiary;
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
                'name' => 'Marrowgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000639',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-segment-professional.test'],
            [
                'name' => 'Hana Wong Marrowgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000006391',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-segment-professional.test'],
            [
                'name' => 'Kenji Chen Marrowgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000006392',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowgate',
            'legal_name' => 'Marrowgate Client Segment Professional',
            'tagline' => 'Client Segment Professional in Jakarta',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '739 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000639',
            'company_email' => 'hello@client-segment-professional.test',
            'whatsapp' => '6200000639',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'MARR-0639',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientSegmentProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Segment Professional record 1 · Hana Wong Marrowgate · Marrowgate'],
            [
                'matter_code' => 'Client Segment Professional record 1 · Hana Wong Marrowgate · Marrowgate',
                'opened_on' => '2026-12-19',
                'hours_logged' => 2581.00,
                'due_on' => '2026-12-19',
                'billable' => true,
                'window_end' => '2026-12-19 08:15:00'
            ]
        );
        ClientSegmentProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Segment Professional record 2 · Kenji Chen Marrowgate · Marrowgate'],
            [
                'matter_code' => 'Client Segment Professional record 2 · Kenji Chen Marrowgate · Marrowgate',
                'opened_on' => '2026-12-20',
                'hours_logged' => 2605.00,
                'due_on' => '2026-12-20',
                'billable' => false,
                'window_end' => '2026-12-20 09:15:00'
            ]
        );
        ClientSegmentProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Segment Professional record 3 · Mei Wong Marrowgate · Marrowgate'],
            [
                'matter_code' => 'Client Segment Professional record 3 · Mei Wong Marrowgate · Marrowgate',
                'opened_on' => '2026-12-21',
                'hours_logged' => 2629.00,
                'due_on' => '2026-12-21',
                'billable' => true,
                'window_end' => '2026-12-21 10:15:00'
            ]
        );
        ClientSegmentProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Segment Professional record 4 · Sora Chen Marrowgate · Marrowgate'],
            [
                'matter_code' => 'Client Segment Professional record 4 · Sora Chen Marrowgate · Marrowgate',
                'opened_on' => '2026-12-22',
                'hours_logged' => 2653.00,
                'due_on' => '2026-12-22',
                'billable' => false,
                'window_end' => '2026-12-22 11:15:00'
            ]
        );
        ClientSegmentProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Professional party 1 · Minh Wong Marrowgate · Marrowgate'],
            [
                'account_name' => 'Client Segment Professional party 1 · Minh Wong Marrowgate · Marrowgate',
                'contact_name' => 'Minh Wong Marrowgate',
                'reference_code' => 'Jakarta Reference 1',
                'window_start' => '2026-12-19 08:15:00',
                'approved_flag' => true,
                'renewal_on' => '2026-12-19'
            ]
        );
        ClientSegmentProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Professional party 2 · Aya Chen Marrowgate · Marrowgate'],
            [
                'account_name' => 'Client Segment Professional party 2 · Aya Chen Marrowgate · Marrowgate',
                'contact_name' => 'Aya Chen Marrowgate',
                'reference_code' => 'Jakarta Reference 2',
                'window_start' => '2026-12-20 09:15:00',
                'approved_flag' => false,
                'renewal_on' => '2026-12-20'
            ]
        );
        ClientSegmentProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Professional party 3 · Wei Wong Marrowgate · Marrowgate'],
            [
                'account_name' => 'Client Segment Professional party 3 · Wei Wong Marrowgate · Marrowgate',
                'contact_name' => 'Wei Wong Marrowgate',
                'reference_code' => 'Jakarta Reference 3',
                'window_start' => '2026-12-21 10:15:00',
                'approved_flag' => true,
                'renewal_on' => '2026-12-21'
            ]
        );
        ClientSegmentProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Professional party 4 · Haruto Chen Marrowgate · Marrowgate'],
            [
                'account_name' => 'Client Segment Professional party 4 · Haruto Chen Marrowgate · Marrowgate',
                'contact_name' => 'Haruto Chen Marrowgate',
                'reference_code' => 'Jakarta Reference 4',
                'window_start' => '2026-12-22 11:15:00',
                'approved_flag' => false,
                'renewal_on' => '2026-12-22'
            ]
        );
        ClientSegmentProfessionalCash::query()->updateOrCreate(
            ['payer_name' => 'Client Segment Professional cash 1 · Linh Wong Marrowgate · Marrowgate'],
            [
                'payer_name' => 'Client Segment Professional cash 1 · Linh Wong Marrowgate · Marrowgate',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'tax_amount' => 2603.00,
                'late_fee' => 2603.00,
                'approved_flag' => true
            ]
        );
        ClientSegmentProfessionalCash::query()->updateOrCreate(
            ['payer_name' => 'Client Segment Professional cash 2 · Jiwoo Chen Marrowgate · Marrowgate'],
            [
                'payer_name' => 'Client Segment Professional cash 2 · Jiwoo Chen Marrowgate · Marrowgate',
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'tax_amount' => 2627.00,
                'late_fee' => 2627.00,
                'approved_flag' => false
            ]
        );
        ClientSegmentProfessionalCash::query()->updateOrCreate(
            ['payer_name' => 'Client Segment Professional cash 3 · An Wong Marrowgate · Marrowgate'],
            [
                'payer_name' => 'Client Segment Professional cash 3 · An Wong Marrowgate · Marrowgate',
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'tax_amount' => 2651.00,
                'late_fee' => 2651.00,
                'approved_flag' => true
            ]
        );
        ClientSegmentProfessionalCash::query()->updateOrCreate(
            ['payer_name' => 'Client Segment Professional cash 4 · Riku Chen Marrowgate · Marrowgate'],
            [
                'payer_name' => 'Client Segment Professional cash 4 · Riku Chen Marrowgate · Marrowgate',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'tax_amount' => 2675.00,
                'late_fee' => 2675.00,
                'approved_flag' => false
            ]
        );
        ClientSegmentProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Client Segment Professional crew 1 · Hana Wong Marrowgate · Marrowgate'],
            [
                'role_title' => 'Client Segment Professional crew 1 · Hana Wong Marrowgate · Marrowgate',
                'shift_name' => 'open',
                'phone_no' => 'Jakarta Phone 1',
                'hired_on' => '2026-12-19',
                'hours_week' => 11,
                'language_name' => 'Hana Wong Marrowgate'
            ]
        );
        ClientSegmentProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Client Segment Professional crew 2 · Kenji Chen Marrowgate · Marrowgate'],
            [
                'role_title' => 'Client Segment Professional crew 2 · Kenji Chen Marrowgate · Marrowgate',
                'shift_name' => 'mid',
                'phone_no' => 'Jakarta Phone 2',
                'hired_on' => '2026-12-20',
                'hours_week' => 16,
                'language_name' => 'Kenji Chen Marrowgate'
            ]
        );
        ClientSegmentProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Client Segment Professional crew 3 · Mei Wong Marrowgate · Marrowgate'],
            [
                'role_title' => 'Client Segment Professional crew 3 · Mei Wong Marrowgate · Marrowgate',
                'shift_name' => 'close',
                'phone_no' => 'Jakarta Phone 3',
                'hired_on' => '2026-12-21',
                'hours_week' => 21,
                'language_name' => 'Mei Wong Marrowgate'
            ]
        );
        ClientSegmentProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Client Segment Professional crew 4 · Sora Chen Marrowgate · Marrowgate'],
            [
                'role_title' => 'Client Segment Professional crew 4 · Sora Chen Marrowgate · Marrowgate',
                'shift_name' => 'night',
                'phone_no' => 'Jakarta Phone 4',
                'hired_on' => '2026-12-22',
                'hours_week' => 26,
                'language_name' => 'Sora Chen Marrowgate'
            ]
        );
        ClientSegmentProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Client Segment Professional supply 1 · Minh Wong Marrowgate · Marrowgate'],
            [
                'item_name' => 'Client Segment Professional supply 1 · Minh Wong Marrowgate · Marrowgate',
                'sku_code' => 'Jakarta Supplier SKU 1',
                'last_cost' => 2625.00,
                'min_order' => 11,
                'warehouse_name' => 'Minh Wong Marrowgate',
                'supply_note' => 'Client Segment Professional supply 1 · Minh Wong Marrowgate · Marrowgate is a professional services row for Marrowgate in Jakarta, Indonesia. The amount on this row is 2625.00 IDR. It belongs on the Suppliers · Client Segment Professional book and is not reused by another application.'
            ]
        );
        ClientSegmentProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Client Segment Professional supply 2 · Aya Chen Marrowgate · Marrowgate'],
            [
                'item_name' => 'Client Segment Professional supply 2 · Aya Chen Marrowgate · Marrowgate',
                'sku_code' => 'Jakarta Supplier SKU 2',
                'last_cost' => 2649.00,
                'min_order' => 16,
                'warehouse_name' => 'Aya Chen Marrowgate',
                'supply_note' => 'Client Segment Professional supply 2 · Aya Chen Marrowgate · Marrowgate is a professional services row for Marrowgate in Jakarta, Indonesia. The amount on this row is 2649.00 IDR. It belongs on the Suppliers · Client Segment Professional book and is not reused by another application.'
            ]
        );
        ClientSegmentProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Client Segment Professional supply 3 · Wei Wong Marrowgate · Marrowgate'],
            [
                'item_name' => 'Client Segment Professional supply 3 · Wei Wong Marrowgate · Marrowgate',
                'sku_code' => 'Jakarta Supplier SKU 3',
                'last_cost' => 2673.00,
                'min_order' => 21,
                'warehouse_name' => 'Wei Wong Marrowgate',
                'supply_note' => 'Client Segment Professional supply 3 · Wei Wong Marrowgate · Marrowgate is a professional services row for Marrowgate in Jakarta, Indonesia. The amount on this row is 2673.00 IDR. It belongs on the Suppliers · Client Segment Professional book and is not reused by another application.'
            ]
        );
        ClientSegmentProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Client Segment Professional supply 4 · Haruto Chen Marrowgate · Marrowgate'],
            [
                'item_name' => 'Client Segment Professional supply 4 · Haruto Chen Marrowgate · Marrowgate',
                'sku_code' => 'Jakarta Supplier SKU 4',
                'last_cost' => 2697.00,
                'min_order' => 26,
                'warehouse_name' => 'Haruto Chen Marrowgate',
                'supply_note' => 'Client Segment Professional supply 4 · Haruto Chen Marrowgate · Marrowgate is a professional services row for Marrowgate in Jakarta, Indonesia. The amount on this row is 2697.00 IDR. It belongs on the Suppliers · Client Segment Professional book and is not reused by another application.'
            ]
        );
        ClientSegmentProfessionalDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Client Segment Professional diary 1 · Linh Wong Marrowgate · Marrowgate'],
            [
                'attachment_ref' => 'Client Segment Professional diary 1 · Linh Wong Marrowgate · Marrowgate',
                'cost_impact' => 2636.00,
                'next_step' => 'Jakarta Next step 1',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 08:15:00',
                'follow_up_on' => '2026-12-19'
            ]
        );
        ClientSegmentProfessionalDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Client Segment Professional diary 2 · Jiwoo Chen Marrowgate · Marrowgate'],
            [
                'attachment_ref' => 'Client Segment Professional diary 2 · Jiwoo Chen Marrowgate · Marrowgate',
                'cost_impact' => 2660.00,
                'next_step' => 'Jakarta Next step 2',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 09:15:00',
                'follow_up_on' => '2026-12-20'
            ]
        );
        ClientSegmentProfessionalDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Client Segment Professional diary 3 · An Wong Marrowgate · Marrowgate'],
            [
                'attachment_ref' => 'Client Segment Professional diary 3 · An Wong Marrowgate · Marrowgate',
                'cost_impact' => 2684.00,
                'next_step' => 'Jakarta Next step 3',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 10:15:00',
                'follow_up_on' => '2026-12-21'
            ]
        );
        ClientSegmentProfessionalDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Client Segment Professional diary 4 · Riku Chen Marrowgate · Marrowgate'],
            [
                'attachment_ref' => 'Client Segment Professional diary 4 · Riku Chen Marrowgate · Marrowgate',
                'cost_impact' => 2708.00,
                'next_step' => 'Jakarta Next step 4',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 11:15:00',
                'follow_up_on' => '2026-12-22'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-segment-professional-open'],
            [
                'title' => 'How Marrowgate opens Client Segment Professional',
                'excerpt' => 'Marrowgate\'s Client Segment Professional is the professional services record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Marrowgate in Jakarta runs Client Segment Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-segment-professional-monday'],
            [
                'title' => 'Client Segment Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Client Segment Professional, then Money · Marrowgate, then Diary · Marrowgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
