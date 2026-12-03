<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesTransportRecord;
use App\Models\UserRolesTransportParty;
use App\Models\UserRolesTransportCash;
use App\Models\UserRolesTransportCrew;
use App\Models\UserRolesTransportSupply;
use App\Models\UserRolesTransportDiary;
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
                'name' => 'Juniperline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000486',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-transport.test'],
            [
                'name' => 'Omar Qureshi Juniperline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000004861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-transport.test'],
            [
                'name' => 'Layla Haddad Juniperline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000004862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperline',
            'legal_name' => 'Juniperline User Roles Transport',
            'tagline' => 'User Roles Transport in Riyadh',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '586 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000486',
            'company_email' => 'hello@user-roles-transport.test',
            'whatsapp' => '96600000486',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'JUNI-0486',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'User Roles Transport record 1 · Omar Qureshi Juniperline · Juniperline'],
            [
                'unit_code' => 'User Roles Transport record 1 · Omar Qureshi Juniperline · Juniperline',
                'plate_no' => 'Riyadh Plate 1',
                'delivered' => true,
                'opened_on' => '2026-12-01',
                'window_start' => '2026-12-01 08:15:00',
                'condition_note' => 'User Roles Transport record 1 · Omar Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4474.00 SAR. It belongs on the User Roles Transport book and is not reused by another application.'
            ]
        );
        UserRolesTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'User Roles Transport record 2 · Layla Haddad Juniperline · Juniperline'],
            [
                'unit_code' => 'User Roles Transport record 2 · Layla Haddad Juniperline · Juniperline',
                'plate_no' => 'Riyadh Plate 2',
                'delivered' => false,
                'opened_on' => '2026-12-02',
                'window_start' => '2026-12-02 09:15:00',
                'condition_note' => 'User Roles Transport record 2 · Layla Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4498.00 SAR. It belongs on the User Roles Transport book and is not reused by another application.'
            ]
        );
        UserRolesTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'User Roles Transport record 3 · Hassan Qureshi Juniperline · Juniperline'],
            [
                'unit_code' => 'User Roles Transport record 3 · Hassan Qureshi Juniperline · Juniperline',
                'plate_no' => 'Riyadh Plate 3',
                'delivered' => true,
                'opened_on' => '2026-12-03',
                'window_start' => '2026-12-03 10:15:00',
                'condition_note' => 'User Roles Transport record 3 · Hassan Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4522.00 SAR. It belongs on the User Roles Transport book and is not reused by another application.'
            ]
        );
        UserRolesTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'User Roles Transport record 4 · Yara Haddad Juniperline · Juniperline'],
            [
                'unit_code' => 'User Roles Transport record 4 · Yara Haddad Juniperline · Juniperline',
                'plate_no' => 'Riyadh Plate 4',
                'delivered' => false,
                'opened_on' => '2026-12-04',
                'window_start' => '2026-12-04 11:15:00',
                'condition_note' => 'User Roles Transport record 4 · Yara Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4546.00 SAR. It belongs on the User Roles Transport book and is not reused by another application.'
            ]
        );
        UserRolesTransportParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Transport party 1 · Karim Qureshi Juniperline · Juniperline'],
            [
                'account_name' => 'User Roles Transport party 1 · Karim Qureshi Juniperline · Juniperline',
                'contact_name' => 'Karim Qureshi Juniperline',
                'credit_ok' => true,
                'due_on' => '2026-12-01',
                'window_end' => '2026-12-01 08:15:00',
                'sequence_no' => 38
            ]
        );
        UserRolesTransportParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Transport party 2 · Hiba Haddad Juniperline · Juniperline'],
            [
                'account_name' => 'User Roles Transport party 2 · Hiba Haddad Juniperline · Juniperline',
                'contact_name' => 'Hiba Haddad Juniperline',
                'credit_ok' => false,
                'due_on' => '2026-12-02',
                'window_end' => '2026-12-02 09:15:00',
                'sequence_no' => 43
            ]
        );
        UserRolesTransportParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Transport party 3 · Samir Qureshi Juniperline · Juniperline'],
            [
                'account_name' => 'User Roles Transport party 3 · Samir Qureshi Juniperline · Juniperline',
                'contact_name' => 'Samir Qureshi Juniperline',
                'credit_ok' => true,
                'due_on' => '2026-12-03',
                'window_end' => '2026-12-03 10:15:00',
                'sequence_no' => 48
            ]
        );
        UserRolesTransportParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Transport party 4 · Dina Haddad Juniperline · Juniperline'],
            [
                'account_name' => 'User Roles Transport party 4 · Dina Haddad Juniperline · Juniperline',
                'contact_name' => 'Dina Haddad Juniperline',
                'credit_ok' => false,
                'due_on' => '2026-12-04',
                'window_end' => '2026-12-04 11:15:00',
                'sequence_no' => 53
            ]
        );
        UserRolesTransportCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Transport cash 1 · Rashid Qureshi Juniperline · Juniperline'],
            [
                'money_title' => 'User Roles Transport cash 1 · Rashid Qureshi Juniperline · Juniperline',
                'payer_name' => 'Rashid Qureshi Juniperline',
                'due_on' => '2026-12-01',
                'receipt_sent' => true,
                'late_fee' => 4496.00,
                'approved_flag' => true
            ]
        );
        UserRolesTransportCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Transport cash 2 · Salma Haddad Juniperline · Juniperline'],
            [
                'money_title' => 'User Roles Transport cash 2 · Salma Haddad Juniperline · Juniperline',
                'payer_name' => 'Salma Haddad Juniperline',
                'due_on' => '2026-12-02',
                'receipt_sent' => false,
                'late_fee' => 4520.00,
                'approved_flag' => false
            ]
        );
        UserRolesTransportCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Transport cash 3 · Farid Qureshi Juniperline · Juniperline'],
            [
                'money_title' => 'User Roles Transport cash 3 · Farid Qureshi Juniperline · Juniperline',
                'payer_name' => 'Farid Qureshi Juniperline',
                'due_on' => '2026-12-03',
                'receipt_sent' => true,
                'late_fee' => 4544.00,
                'approved_flag' => true
            ]
        );
        UserRolesTransportCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Transport cash 4 · Amira Haddad Juniperline · Juniperline'],
            [
                'money_title' => 'User Roles Transport cash 4 · Amira Haddad Juniperline · Juniperline',
                'payer_name' => 'Amira Haddad Juniperline',
                'due_on' => '2026-12-04',
                'receipt_sent' => false,
                'late_fee' => 4568.00,
                'approved_flag' => false
            ]
        );
        UserRolesTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Transport crew 1 · Omar Qureshi Juniperline · Juniperline'],
            [
                'crew_name' => 'User Roles Transport crew 1 · Omar Qureshi Juniperline · Juniperline',
                'role_title' => 'Riyadh Role title 1',
                'phone_no' => 'Riyadh Phone 1',
                'station_name' => 'Omar Qureshi Juniperline',
                'badge_code' => 'Riyadh Badge 1',
                'crew_note' => 'User Roles Transport crew 1 · Omar Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4507.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        UserRolesTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Transport crew 2 · Layla Haddad Juniperline · Juniperline'],
            [
                'crew_name' => 'User Roles Transport crew 2 · Layla Haddad Juniperline · Juniperline',
                'role_title' => 'Riyadh Role title 2',
                'phone_no' => 'Riyadh Phone 2',
                'station_name' => 'Layla Haddad Juniperline',
                'badge_code' => 'Riyadh Badge 2',
                'crew_note' => 'User Roles Transport crew 2 · Layla Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4531.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        UserRolesTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Transport crew 3 · Hassan Qureshi Juniperline · Juniperline'],
            [
                'crew_name' => 'User Roles Transport crew 3 · Hassan Qureshi Juniperline · Juniperline',
                'role_title' => 'Riyadh Role title 3',
                'phone_no' => 'Riyadh Phone 3',
                'station_name' => 'Hassan Qureshi Juniperline',
                'badge_code' => 'Riyadh Badge 3',
                'crew_note' => 'User Roles Transport crew 3 · Hassan Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4555.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        UserRolesTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Transport crew 4 · Yara Haddad Juniperline · Juniperline'],
            [
                'crew_name' => 'User Roles Transport crew 4 · Yara Haddad Juniperline · Juniperline',
                'role_title' => 'Riyadh Role title 4',
                'phone_no' => 'Riyadh Phone 4',
                'station_name' => 'Yara Haddad Juniperline',
                'badge_code' => 'Riyadh Badge 4',
                'crew_note' => 'User Roles Transport crew 4 · Yara Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4579.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        UserRolesTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Transport supply 1 · Karim Qureshi Juniperline · Juniperline'],
            [
                'supplier_name' => 'User Roles Transport supply 1 · Karim Qureshi Juniperline · Juniperline',
                'item_name' => 'Karim Qureshi Juniperline',
                'lead_days' => 38,
                'min_order' => 38,
                'quality_ok' => true,
                'warehouse_name' => 'Karim Qureshi Juniperline'
            ]
        );
        UserRolesTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Transport supply 2 · Hiba Haddad Juniperline · Juniperline'],
            [
                'supplier_name' => 'User Roles Transport supply 2 · Hiba Haddad Juniperline · Juniperline',
                'item_name' => 'Hiba Haddad Juniperline',
                'lead_days' => 43,
                'min_order' => 43,
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Haddad Juniperline'
            ]
        );
        UserRolesTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Transport supply 3 · Samir Qureshi Juniperline · Juniperline'],
            [
                'supplier_name' => 'User Roles Transport supply 3 · Samir Qureshi Juniperline · Juniperline',
                'item_name' => 'Samir Qureshi Juniperline',
                'lead_days' => 48,
                'min_order' => 48,
                'quality_ok' => true,
                'warehouse_name' => 'Samir Qureshi Juniperline'
            ]
        );
        UserRolesTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Transport supply 4 · Dina Haddad Juniperline · Juniperline'],
            [
                'supplier_name' => 'User Roles Transport supply 4 · Dina Haddad Juniperline · Juniperline',
                'item_name' => 'Dina Haddad Juniperline',
                'lead_days' => 53,
                'min_order' => 53,
                'quality_ok' => false,
                'warehouse_name' => 'Dina Haddad Juniperline'
            ]
        );
        UserRolesTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Transport diary 1 · Rashid Qureshi Juniperline · Juniperline'],
            [
                'entry_title' => 'User Roles Transport diary 1 · Rashid Qureshi Juniperline · Juniperline',
                'happened_on' => '2026-12-01',
                'entry_body' => 'User Roles Transport diary 1 · Rashid Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4529.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 4529.00,
                'diary_note' => 'User Roles Transport diary 1 · Rashid Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4529.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.'
            ]
        );
        UserRolesTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Transport diary 2 · Salma Haddad Juniperline · Juniperline'],
            [
                'entry_title' => 'User Roles Transport diary 2 · Salma Haddad Juniperline · Juniperline',
                'happened_on' => '2026-12-02',
                'entry_body' => 'User Roles Transport diary 2 · Salma Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4553.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 4553.00,
                'diary_note' => 'User Roles Transport diary 2 · Salma Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4553.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.'
            ]
        );
        UserRolesTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Transport diary 3 · Farid Qureshi Juniperline · Juniperline'],
            [
                'entry_title' => 'User Roles Transport diary 3 · Farid Qureshi Juniperline · Juniperline',
                'happened_on' => '2026-12-03',
                'entry_body' => 'User Roles Transport diary 3 · Farid Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4577.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 4577.00,
                'diary_note' => 'User Roles Transport diary 3 · Farid Qureshi Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4577.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.'
            ]
        );
        UserRolesTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Transport diary 4 · Amira Haddad Juniperline · Juniperline'],
            [
                'entry_title' => 'User Roles Transport diary 4 · Amira Haddad Juniperline · Juniperline',
                'happened_on' => '2026-12-04',
                'entry_body' => 'User Roles Transport diary 4 · Amira Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4601.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 4601.00,
                'diary_note' => 'User Roles Transport diary 4 · Amira Haddad Juniperline · Juniperline is a transport row for Juniperline in Riyadh, Saudi Arabia. The amount on this row is 4601.00 SAR. It belongs on the Diary · Juniperline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-transport-open'],
            [
                'title' => 'How Juniperline opens User Roles Transport',
                'excerpt' => 'Riyadh is where Juniperline put User Roles Transport. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Juniperline in Riyadh runs User Roles Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-transport-monday'],
            [
                'title' => 'User Roles Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open User Roles Transport, then Money · Juniperline, then Diary · Juniperline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
