<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PetShopManagerRecord;
use App\Models\PetShopManagerParty;
use App\Models\PetShopManagerCash;
use App\Models\PetShopManagerCrew;
use App\Models\PetShopManagerSupply;
use App\Models\PetShopManagerDiary;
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
                'name' => 'Keeldock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000837',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pet-shop-manager.test'],
            [
                'name' => 'Mateo Almeida Keeldock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000008371',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@pet-shop-manager.test'],
            [
                'name' => 'Sofia Costa Keeldock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000008372',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keeldock',
            'legal_name' => 'Keeldock Pet Shop Manager',
            'tagline' => 'Pet Shop Manager in Sao Paulo',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '937 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000837',
            'company_email' => 'hello@pet-shop-manager.test',
            'whatsapp' => '5500000837',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'KEEL-0837',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PetShopManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Pet Shop Manager record 1 · Mateo Almeida Keeldock · Keeldock'],
            [
                'job_title' => 'Pet Shop Manager record 1 · Mateo Almeida Keeldock · Keeldock',
                'booked_for' => '2026-12-01 08:15:00',
                'qty_done' => 29,
                'money_amount' => 1543.00,
                'window_start' => '2026-12-01 08:15:00',
                'tax_amount' => 1543.00
            ]
        );
        PetShopManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Pet Shop Manager record 2 · Sofia Costa Keeldock · Keeldock'],
            [
                'job_title' => 'Pet Shop Manager record 2 · Sofia Costa Keeldock · Keeldock',
                'booked_for' => '2026-12-02 09:15:00',
                'qty_done' => 34,
                'money_amount' => 1567.00,
                'window_start' => '2026-12-02 09:15:00',
                'tax_amount' => 1567.00
            ]
        );
        PetShopManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Pet Shop Manager record 3 · Camila Almeida Keeldock · Keeldock'],
            [
                'job_title' => 'Pet Shop Manager record 3 · Camila Almeida Keeldock · Keeldock',
                'booked_for' => '2026-12-03 10:15:00',
                'qty_done' => 39,
                'money_amount' => 1591.00,
                'window_start' => '2026-12-03 10:15:00',
                'tax_amount' => 1591.00
            ]
        );
        PetShopManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Pet Shop Manager record 4 · Andre Costa Keeldock · Keeldock'],
            [
                'job_title' => 'Pet Shop Manager record 4 · Andre Costa Keeldock · Keeldock',
                'booked_for' => '2026-12-04 11:15:00',
                'qty_done' => 44,
                'money_amount' => 1615.00,
                'window_start' => '2026-12-04 11:15:00',
                'tax_amount' => 1615.00
            ]
        );
        PetShopManagerParty::query()->updateOrCreate(
            ['account_name' => 'Pet Shop Manager party 1 · Lucia Almeida Keeldock · Keeldock'],
            [
                'account_name' => 'Pet Shop Manager party 1 · Lucia Almeida Keeldock · Keeldock',
                'contact_name' => 'Lucia Almeida Keeldock',
                'quantity_count' => 29,
                'window_start' => '2026-12-01 08:15:00',
                'tax_amount' => 1554.00,
                'balance_due' => 1554.00
            ]
        );
        PetShopManagerParty::query()->updateOrCreate(
            ['account_name' => 'Pet Shop Manager party 2 · Diego Costa Keeldock · Keeldock'],
            [
                'account_name' => 'Pet Shop Manager party 2 · Diego Costa Keeldock · Keeldock',
                'contact_name' => 'Diego Costa Keeldock',
                'quantity_count' => 34,
                'window_start' => '2026-12-02 09:15:00',
                'tax_amount' => 1578.00,
                'balance_due' => 1578.00
            ]
        );
        PetShopManagerParty::query()->updateOrCreate(
            ['account_name' => 'Pet Shop Manager party 3 · Valentina Almeida Keeldock · Keeldock'],
            [
                'account_name' => 'Pet Shop Manager party 3 · Valentina Almeida Keeldock · Keeldock',
                'contact_name' => 'Valentina Almeida Keeldock',
                'quantity_count' => 39,
                'window_start' => '2026-12-03 10:15:00',
                'tax_amount' => 1602.00,
                'balance_due' => 1602.00
            ]
        );
        PetShopManagerParty::query()->updateOrCreate(
            ['account_name' => 'Pet Shop Manager party 4 · Noah Costa Keeldock · Keeldock'],
            [
                'account_name' => 'Pet Shop Manager party 4 · Noah Costa Keeldock · Keeldock',
                'contact_name' => 'Noah Costa Keeldock',
                'quantity_count' => 44,
                'window_start' => '2026-12-04 11:15:00',
                'tax_amount' => 1626.00,
                'balance_due' => 1626.00
            ]
        );
        PetShopManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Pet Shop Manager cash 1 · Isabella Almeida Keeldock · Keeldock'],
            [
                'reference_code' => 'Pet Shop Manager cash 1 · Isabella Almeida Keeldock · Keeldock',
                'receipt_sent' => true,
                'currency_code' => 'Sao Paulo Currency 1',
                'due_on' => '2026-12-01',
                'net_amount' => 1565.00,
                'paid_amount' => 1565.00
            ]
        );
        PetShopManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Pet Shop Manager cash 2 · Leo Costa Keeldock · Keeldock'],
            [
                'reference_code' => 'Pet Shop Manager cash 2 · Leo Costa Keeldock · Keeldock',
                'receipt_sent' => false,
                'currency_code' => 'Sao Paulo Currency 2',
                'due_on' => '2026-12-02',
                'net_amount' => 1589.00,
                'paid_amount' => 1589.00
            ]
        );
        PetShopManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Pet Shop Manager cash 3 · Maya Almeida Keeldock · Keeldock'],
            [
                'reference_code' => 'Pet Shop Manager cash 3 · Maya Almeida Keeldock · Keeldock',
                'receipt_sent' => true,
                'currency_code' => 'Sao Paulo Currency 3',
                'due_on' => '2026-12-03',
                'net_amount' => 1613.00,
                'paid_amount' => 1613.00
            ]
        );
        PetShopManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Pet Shop Manager cash 4 · Owen Costa Keeldock · Keeldock'],
            [
                'reference_code' => 'Pet Shop Manager cash 4 · Owen Costa Keeldock · Keeldock',
                'receipt_sent' => false,
                'currency_code' => 'Sao Paulo Currency 4',
                'due_on' => '2026-12-04',
                'net_amount' => 1637.00,
                'paid_amount' => 1637.00
            ]
        );
        PetShopManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Pet Shop Manager crew 1 · Mateo Almeida Keeldock · Keeldock'],
            [
                'phone_no' => 'Pet Shop Manager crew 1 · Mateo Almeida Keeldock · Keeldock',
                'skill_name' => 'Mateo Almeida Keeldock',
                'overtime_ok' => true,
                'badge_code' => 'Sao Paulo Badge 1',
                'crew_note' => 'Pet Shop Manager crew 1 · Mateo Almeida Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1576.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'hourly_rate' => 1576.00
            ]
        );
        PetShopManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Pet Shop Manager crew 2 · Sofia Costa Keeldock · Keeldock'],
            [
                'phone_no' => 'Pet Shop Manager crew 2 · Sofia Costa Keeldock · Keeldock',
                'skill_name' => 'Sofia Costa Keeldock',
                'overtime_ok' => false,
                'badge_code' => 'Sao Paulo Badge 2',
                'crew_note' => 'Pet Shop Manager crew 2 · Sofia Costa Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1600.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'hourly_rate' => 1600.00
            ]
        );
        PetShopManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Pet Shop Manager crew 3 · Camila Almeida Keeldock · Keeldock'],
            [
                'phone_no' => 'Pet Shop Manager crew 3 · Camila Almeida Keeldock · Keeldock',
                'skill_name' => 'Camila Almeida Keeldock',
                'overtime_ok' => true,
                'badge_code' => 'Sao Paulo Badge 3',
                'crew_note' => 'Pet Shop Manager crew 3 · Camila Almeida Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1624.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'hourly_rate' => 1624.00
            ]
        );
        PetShopManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Pet Shop Manager crew 4 · Andre Costa Keeldock · Keeldock'],
            [
                'phone_no' => 'Pet Shop Manager crew 4 · Andre Costa Keeldock · Keeldock',
                'skill_name' => 'Andre Costa Keeldock',
                'overtime_ok' => false,
                'badge_code' => 'Sao Paulo Badge 4',
                'crew_note' => 'Pet Shop Manager crew 4 · Andre Costa Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1648.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'hourly_rate' => 1648.00
            ]
        );
        PetShopManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Pet Shop Manager supply 1 · Lucia Almeida Keeldock · Keeldock'],
            [
                'warehouse_name' => 'Pet Shop Manager supply 1 · Lucia Almeida Keeldock · Keeldock',
                'pack_qty' => 29,
                'lead_days' => 29,
                'preferred' => true,
                'min_order' => 29,
                'contract_until' => '2026-12-01'
            ]
        );
        PetShopManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Pet Shop Manager supply 2 · Diego Costa Keeldock · Keeldock'],
            [
                'warehouse_name' => 'Pet Shop Manager supply 2 · Diego Costa Keeldock · Keeldock',
                'pack_qty' => 34,
                'lead_days' => 34,
                'preferred' => false,
                'min_order' => 34,
                'contract_until' => '2026-12-02'
            ]
        );
        PetShopManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Pet Shop Manager supply 3 · Valentina Almeida Keeldock · Keeldock'],
            [
                'warehouse_name' => 'Pet Shop Manager supply 3 · Valentina Almeida Keeldock · Keeldock',
                'pack_qty' => 39,
                'lead_days' => 39,
                'preferred' => true,
                'min_order' => 39,
                'contract_until' => '2026-12-03'
            ]
        );
        PetShopManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Pet Shop Manager supply 4 · Noah Costa Keeldock · Keeldock'],
            [
                'warehouse_name' => 'Pet Shop Manager supply 4 · Noah Costa Keeldock · Keeldock',
                'pack_qty' => 44,
                'lead_days' => 44,
                'preferred' => false,
                'min_order' => 44,
                'contract_until' => '2026-12-04'
            ]
        );
        PetShopManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Pet Shop Manager diary 1 · Isabella Almeida Keeldock · Keeldock'],
            [
                'owner_name' => 'Pet Shop Manager diary 1 · Isabella Almeida Keeldock · Keeldock',
                'closed_flag' => true,
                'entry_body' => 'Pet Shop Manager diary 1 · Isabella Almeida Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1598.00 BRL. It belongs on the Diary · Keeldock book and is not reused by another application.',
                'witness_name' => 'Isabella Almeida Keeldock',
                'minutes_spent' => 29,
                'public_flag' => true
            ]
        );
        PetShopManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Pet Shop Manager diary 2 · Leo Costa Keeldock · Keeldock'],
            [
                'owner_name' => 'Pet Shop Manager diary 2 · Leo Costa Keeldock · Keeldock',
                'closed_flag' => false,
                'entry_body' => 'Pet Shop Manager diary 2 · Leo Costa Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1622.00 BRL. It belongs on the Diary · Keeldock book and is not reused by another application.',
                'witness_name' => 'Leo Costa Keeldock',
                'minutes_spent' => 34,
                'public_flag' => false
            ]
        );
        PetShopManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Pet Shop Manager diary 3 · Maya Almeida Keeldock · Keeldock'],
            [
                'owner_name' => 'Pet Shop Manager diary 3 · Maya Almeida Keeldock · Keeldock',
                'closed_flag' => true,
                'entry_body' => 'Pet Shop Manager diary 3 · Maya Almeida Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1646.00 BRL. It belongs on the Diary · Keeldock book and is not reused by another application.',
                'witness_name' => 'Maya Almeida Keeldock',
                'minutes_spent' => 39,
                'public_flag' => true
            ]
        );
        PetShopManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Pet Shop Manager diary 4 · Owen Costa Keeldock · Keeldock'],
            [
                'owner_name' => 'Pet Shop Manager diary 4 · Owen Costa Keeldock · Keeldock',
                'closed_flag' => false,
                'entry_body' => 'Pet Shop Manager diary 4 · Owen Costa Keeldock · Keeldock is a local business row for Keeldock in Sao Paulo, Brazil. The amount on this row is 1670.00 BRL. It belongs on the Diary · Keeldock book and is not reused by another application.',
                'witness_name' => 'Owen Costa Keeldock',
                'minutes_spent' => 44,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'pet-shop-manager-open'],
            [
                'title' => 'How Keeldock opens Pet Shop Manager',
                'excerpt' => 'Open Keeldock when the desk in Sao Paulo needs Pet Shop Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Keeldock in Sao Paulo runs Pet Shop Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'pet-shop-manager-monday'],
            [
                'title' => 'Pet Shop Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Pet Shop Manager, then Money · Keeldock, then Diary · Keeldock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
