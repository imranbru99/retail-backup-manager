<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailBackupManagerRecord;
use App\Models\RetailBackupManagerParty;
use App\Models\RetailBackupManagerCash;
use App\Models\RetailBackupManagerCrew;
use App\Models\RetailBackupManagerSupply;
use App\Models\RetailBackupManagerDiary;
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
                'name' => 'Amberworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000063',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-backup-manager.test'],
            [
                'name' => 'Elena Keller Amberworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000000631',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-backup-manager.test'],
            [
                'name' => 'Jonas Lind Amberworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000000632',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberworks',
            'legal_name' => 'Amberworks Retail Backup Manager',
            'tagline' => 'Retail Backup Manager in Madrid',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '163 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000063',
            'company_email' => 'hello@retail-backup-manager.test',
            'whatsapp' => '3400000063',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'AMBE-0063',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailBackupManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Backup Manager record 1 · Elena Keller Amberworks · Amberworks'],
            [
                'counter_name' => 'Retail Backup Manager record 1 · Elena Keller Amberworks · Amberworks',
                'sku_code' => 'Madrid SKU 1',
                'aisle_code' => 'Madrid Aisle 1',
                'floor_note' => 'Retail Backup Manager record 1 · Elena Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1237.00 EUR. It belongs on the Retail Backup Manager book and is not reused by another application.',
                'priority_band' => 'low',
                'sequence_no' => 65
            ]
        );
        RetailBackupManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Backup Manager record 2 · Jonas Lind Amberworks · Amberworks'],
            [
                'counter_name' => 'Retail Backup Manager record 2 · Jonas Lind Amberworks · Amberworks',
                'sku_code' => 'Madrid SKU 2',
                'aisle_code' => 'Madrid Aisle 2',
                'floor_note' => 'Retail Backup Manager record 2 · Jonas Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1261.00 EUR. It belongs on the Retail Backup Manager book and is not reused by another application.',
                'priority_band' => 'normal',
                'sequence_no' => 70
            ]
        );
        RetailBackupManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Backup Manager record 3 · Ines Keller Amberworks · Amberworks'],
            [
                'counter_name' => 'Retail Backup Manager record 3 · Ines Keller Amberworks · Amberworks',
                'sku_code' => 'Madrid SKU 3',
                'aisle_code' => 'Madrid Aisle 3',
                'floor_note' => 'Retail Backup Manager record 3 · Ines Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1285.00 EUR. It belongs on the Retail Backup Manager book and is not reused by another application.',
                'priority_band' => 'high',
                'sequence_no' => 75
            ]
        );
        RetailBackupManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Backup Manager record 4 · Hugo Lind Amberworks · Amberworks'],
            [
                'counter_name' => 'Retail Backup Manager record 4 · Hugo Lind Amberworks · Amberworks',
                'sku_code' => 'Madrid SKU 4',
                'aisle_code' => 'Madrid Aisle 4',
                'floor_note' => 'Retail Backup Manager record 4 · Hugo Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1309.00 EUR. It belongs on the Retail Backup Manager book and is not reused by another application.',
                'priority_band' => 'urgent',
                'sequence_no' => 80
            ]
        );
        RetailBackupManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Backup Manager party 1 · Greta Keller Amberworks · Amberworks'],
            [
                'shopper_name' => 'Retail Backup Manager party 1 · Greta Keller Amberworks · Amberworks',
                'loyalty_code' => 'Madrid Loyalty code 1',
                'visit_count' => 65,
                'last_visit_on' => '2026-12-10',
                'credit_ok' => true,
                'sequence_no' => 65
            ]
        );
        RetailBackupManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Backup Manager party 2 · Luca Lind Amberworks · Amberworks'],
            [
                'shopper_name' => 'Retail Backup Manager party 2 · Luca Lind Amberworks · Amberworks',
                'loyalty_code' => 'Madrid Loyalty code 2',
                'visit_count' => 70,
                'last_visit_on' => '2026-12-11',
                'credit_ok' => false,
                'sequence_no' => 70
            ]
        );
        RetailBackupManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Backup Manager party 3 · Freya Keller Amberworks · Amberworks'],
            [
                'shopper_name' => 'Retail Backup Manager party 3 · Freya Keller Amberworks · Amberworks',
                'loyalty_code' => 'Madrid Loyalty code 3',
                'visit_count' => 75,
                'last_visit_on' => '2026-12-12',
                'credit_ok' => true,
                'sequence_no' => 75
            ]
        );
        RetailBackupManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Backup Manager party 4 · Mateo Lind Amberworks · Amberworks'],
            [
                'shopper_name' => 'Retail Backup Manager party 4 · Mateo Lind Amberworks · Amberworks',
                'loyalty_code' => 'Madrid Loyalty code 4',
                'visit_count' => 80,
                'last_visit_on' => '2026-12-13',
                'credit_ok' => false,
                'sequence_no' => 80
            ]
        );
        RetailBackupManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Backup Manager cash 1 · Clara Keller Amberworks · Amberworks'],
            [
                'money_title' => 'Retail Backup Manager cash 1 · Clara Keller Amberworks · Amberworks',
                'issued_on' => '2026-12-10',
                'net_amount' => 1259.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-10',
                'currency_code' => 'Madrid Currency 1'
            ]
        );
        RetailBackupManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Backup Manager cash 2 · Soren Lind Amberworks · Amberworks'],
            [
                'money_title' => 'Retail Backup Manager cash 2 · Soren Lind Amberworks · Amberworks',
                'issued_on' => '2026-12-11',
                'net_amount' => 1283.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-11',
                'currency_code' => 'Madrid Currency 2'
            ]
        );
        RetailBackupManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Backup Manager cash 3 · Petra Keller Amberworks · Amberworks'],
            [
                'money_title' => 'Retail Backup Manager cash 3 · Petra Keller Amberworks · Amberworks',
                'issued_on' => '2026-12-12',
                'net_amount' => 1307.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-12',
                'currency_code' => 'Madrid Currency 3'
            ]
        );
        RetailBackupManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Backup Manager cash 4 · Nolan Lind Amberworks · Amberworks'],
            [
                'money_title' => 'Retail Backup Manager cash 4 · Nolan Lind Amberworks · Amberworks',
                'issued_on' => '2026-12-13',
                'net_amount' => 1331.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-13',
                'currency_code' => 'Madrid Currency 4'
            ]
        );
        RetailBackupManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Backup Manager crew 1 · Elena Keller Amberworks · Amberworks'],
            [
                'crew_name' => 'Retail Backup Manager crew 1 · Elena Keller Amberworks · Amberworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-10',
                'active_crew' => true,
                'crew_note' => 'Retail Backup Manager crew 1 · Elena Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1270.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'emergency_name' => 'Elena Keller Amberworks'
            ]
        );
        RetailBackupManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Backup Manager crew 2 · Jonas Lind Amberworks · Amberworks'],
            [
                'crew_name' => 'Retail Backup Manager crew 2 · Jonas Lind Amberworks · Amberworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-11',
                'active_crew' => false,
                'crew_note' => 'Retail Backup Manager crew 2 · Jonas Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1294.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'emergency_name' => 'Jonas Lind Amberworks'
            ]
        );
        RetailBackupManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Backup Manager crew 3 · Ines Keller Amberworks · Amberworks'],
            [
                'crew_name' => 'Retail Backup Manager crew 3 · Ines Keller Amberworks · Amberworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-12',
                'active_crew' => true,
                'crew_note' => 'Retail Backup Manager crew 3 · Ines Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1318.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'emergency_name' => 'Ines Keller Amberworks'
            ]
        );
        RetailBackupManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Backup Manager crew 4 · Hugo Lind Amberworks · Amberworks'],
            [
                'crew_name' => 'Retail Backup Manager crew 4 · Hugo Lind Amberworks · Amberworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-13',
                'active_crew' => false,
                'crew_note' => 'Retail Backup Manager crew 4 · Hugo Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1342.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'emergency_name' => 'Hugo Lind Amberworks'
            ]
        );
        RetailBackupManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Backup Manager supply 1 · Greta Keller Amberworks · Amberworks'],
            [
                'supplier_name' => 'Retail Backup Manager supply 1 · Greta Keller Amberworks · Amberworks',
                'sku_code' => 'Madrid Supplier SKU 1',
                'next_delivery' => '2026-12-10',
                'contract_until' => '2026-12-10',
                'supply_note' => 'Retail Backup Manager supply 1 · Greta Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1281.00 EUR. It belongs on the Suppliers · Retail Backup Manager book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 1'
            ]
        );
        RetailBackupManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Backup Manager supply 2 · Luca Lind Amberworks · Amberworks'],
            [
                'supplier_name' => 'Retail Backup Manager supply 2 · Luca Lind Amberworks · Amberworks',
                'sku_code' => 'Madrid Supplier SKU 2',
                'next_delivery' => '2026-12-11',
                'contract_until' => '2026-12-11',
                'supply_note' => 'Retail Backup Manager supply 2 · Luca Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1305.00 EUR. It belongs on the Suppliers · Retail Backup Manager book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 2'
            ]
        );
        RetailBackupManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Backup Manager supply 3 · Freya Keller Amberworks · Amberworks'],
            [
                'supplier_name' => 'Retail Backup Manager supply 3 · Freya Keller Amberworks · Amberworks',
                'sku_code' => 'Madrid Supplier SKU 3',
                'next_delivery' => '2026-12-12',
                'contract_until' => '2026-12-12',
                'supply_note' => 'Retail Backup Manager supply 3 · Freya Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1329.00 EUR. It belongs on the Suppliers · Retail Backup Manager book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 3'
            ]
        );
        RetailBackupManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Backup Manager supply 4 · Mateo Lind Amberworks · Amberworks'],
            [
                'supplier_name' => 'Retail Backup Manager supply 4 · Mateo Lind Amberworks · Amberworks',
                'sku_code' => 'Madrid Supplier SKU 4',
                'next_delivery' => '2026-12-13',
                'contract_until' => '2026-12-13',
                'supply_note' => 'Retail Backup Manager supply 4 · Mateo Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1353.00 EUR. It belongs on the Suppliers · Retail Backup Manager book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 4'
            ]
        );
        RetailBackupManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Backup Manager diary 1 · Clara Keller Amberworks · Amberworks'],
            [
                'entry_title' => 'Retail Backup Manager diary 1 · Clara Keller Amberworks · Amberworks',
                'happened_at' => '2026-12-10 08:15:00',
                'attachment_ref' => 'Madrid File reference 1',
                'cost_impact' => 1292.00,
                'next_step' => 'Madrid Next step 1',
                'diary_note' => 'Retail Backup Manager diary 1 · Clara Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1292.00 EUR. It belongs on the Diary · Amberworks book and is not reused by another application.'
            ]
        );
        RetailBackupManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Backup Manager diary 2 · Soren Lind Amberworks · Amberworks'],
            [
                'entry_title' => 'Retail Backup Manager diary 2 · Soren Lind Amberworks · Amberworks',
                'happened_at' => '2026-12-11 09:15:00',
                'attachment_ref' => 'Madrid File reference 2',
                'cost_impact' => 1316.00,
                'next_step' => 'Madrid Next step 2',
                'diary_note' => 'Retail Backup Manager diary 2 · Soren Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1316.00 EUR. It belongs on the Diary · Amberworks book and is not reused by another application.'
            ]
        );
        RetailBackupManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Backup Manager diary 3 · Petra Keller Amberworks · Amberworks'],
            [
                'entry_title' => 'Retail Backup Manager diary 3 · Petra Keller Amberworks · Amberworks',
                'happened_at' => '2026-12-12 10:15:00',
                'attachment_ref' => 'Madrid File reference 3',
                'cost_impact' => 1340.00,
                'next_step' => 'Madrid Next step 3',
                'diary_note' => 'Retail Backup Manager diary 3 · Petra Keller Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1340.00 EUR. It belongs on the Diary · Amberworks book and is not reused by another application.'
            ]
        );
        RetailBackupManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Backup Manager diary 4 · Nolan Lind Amberworks · Amberworks'],
            [
                'entry_title' => 'Retail Backup Manager diary 4 · Nolan Lind Amberworks · Amberworks',
                'happened_at' => '2026-12-13 11:15:00',
                'attachment_ref' => 'Madrid File reference 4',
                'cost_impact' => 1364.00,
                'next_step' => 'Madrid Next step 4',
                'diary_note' => 'Retail Backup Manager diary 4 · Nolan Lind Amberworks · Amberworks is a retail row for Amberworks in Madrid, Spain. The amount on this row is 1364.00 EUR. It belongs on the Diary · Amberworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-backup-manager-open'],
            [
                'title' => 'How Amberworks opens Retail Backup Manager',
                'excerpt' => 'Amberworks\'s Retail Backup Manager is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Amberworks in Madrid runs Retail Backup Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-backup-manager-monday'],
            [
                'title' => 'Retail Backup Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Backup Manager, then Money · Amberworks, then Diary · Amberworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
