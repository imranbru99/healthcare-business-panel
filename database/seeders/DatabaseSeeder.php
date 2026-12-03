<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HealthcareBusinessPanelRecord;
use App\Models\HealthcareBusinessPanelParty;
use App\Models\HealthcareBusinessPanelCash;
use App\Models\HealthcareBusinessPanelCrew;
use App\Models\HealthcareBusinessPanelSupply;
use App\Models\HealthcareBusinessPanelDiary;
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
                'name' => 'Nimbusandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000340',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@healthcare-business-panel.test'],
            [
                'name' => 'Elena Horvat Nimbusandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000003401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@healthcare-business-panel.test'],
            [
                'name' => 'Jonas Silva Nimbusandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000003402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusandco',
            'legal_name' => 'Nimbusandco Healthcare Business Panel',
            'tagline' => 'Healthcare Business Panel in Lisbon',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '440 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000340',
            'company_email' => 'hello@healthcare-business-panel.test',
            'whatsapp' => '35100000340',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'NIMB-0340',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HealthcareBusinessPanelRecord::query()->updateOrCreate(
            ['chart_no' => 'Healthcare Business Panel record 1 · Elena Horvat Nimbusandco · Nimbusandco'],
            [
                'chart_no' => 'Healthcare Business Panel record 1 · Elena Horvat Nimbusandco · Nimbusandco',
                'clinician_name' => 'Elena Horvat Nimbusandco',
                'fee_amount' => 1700.00,
                'location_name' => 'Elena Horvat Nimbusandco',
                'handler_name' => 'Elena Horvat Nimbusandco',
                'sequence_no' => 72
            ]
        );
        HealthcareBusinessPanelRecord::query()->updateOrCreate(
            ['chart_no' => 'Healthcare Business Panel record 2 · Jonas Silva Nimbusandco · Nimbusandco'],
            [
                'chart_no' => 'Healthcare Business Panel record 2 · Jonas Silva Nimbusandco · Nimbusandco',
                'clinician_name' => 'Jonas Silva Nimbusandco',
                'fee_amount' => 1724.00,
                'location_name' => 'Jonas Silva Nimbusandco',
                'handler_name' => 'Jonas Silva Nimbusandco',
                'sequence_no' => 77
            ]
        );
        HealthcareBusinessPanelRecord::query()->updateOrCreate(
            ['chart_no' => 'Healthcare Business Panel record 3 · Ines Horvat Nimbusandco · Nimbusandco'],
            [
                'chart_no' => 'Healthcare Business Panel record 3 · Ines Horvat Nimbusandco · Nimbusandco',
                'clinician_name' => 'Ines Horvat Nimbusandco',
                'fee_amount' => 1748.00,
                'location_name' => 'Ines Horvat Nimbusandco',
                'handler_name' => 'Ines Horvat Nimbusandco',
                'sequence_no' => 82
            ]
        );
        HealthcareBusinessPanelRecord::query()->updateOrCreate(
            ['chart_no' => 'Healthcare Business Panel record 4 · Hugo Silva Nimbusandco · Nimbusandco'],
            [
                'chart_no' => 'Healthcare Business Panel record 4 · Hugo Silva Nimbusandco · Nimbusandco',
                'clinician_name' => 'Hugo Silva Nimbusandco',
                'fee_amount' => 1772.00,
                'location_name' => 'Hugo Silva Nimbusandco',
                'handler_name' => 'Hugo Silva Nimbusandco',
                'sequence_no' => 87
            ]
        );
        HealthcareBusinessPanelParty::query()->updateOrCreate(
            ['patient_name' => 'Healthcare Business Panel party 1 · Greta Horvat Nimbusandco · Nimbusandco'],
            [
                'patient_name' => 'Healthcare Business Panel party 1 · Greta Horvat Nimbusandco · Nimbusandco',
                'chart_no' => 'Lisbon Chart 1',
                'visit_count' => 72,
                'consent_on_file' => true,
                'phone_no' => 'Lisbon Phone 1',
                'window_start' => '2026-12-17 08:15:00'
            ]
        );
        HealthcareBusinessPanelParty::query()->updateOrCreate(
            ['patient_name' => 'Healthcare Business Panel party 2 · Luca Silva Nimbusandco · Nimbusandco'],
            [
                'patient_name' => 'Healthcare Business Panel party 2 · Luca Silva Nimbusandco · Nimbusandco',
                'chart_no' => 'Lisbon Chart 2',
                'visit_count' => 77,
                'consent_on_file' => false,
                'phone_no' => 'Lisbon Phone 2',
                'window_start' => '2026-12-18 09:15:00'
            ]
        );
        HealthcareBusinessPanelParty::query()->updateOrCreate(
            ['patient_name' => 'Healthcare Business Panel party 3 · Freya Horvat Nimbusandco · Nimbusandco'],
            [
                'patient_name' => 'Healthcare Business Panel party 3 · Freya Horvat Nimbusandco · Nimbusandco',
                'chart_no' => 'Lisbon Chart 3',
                'visit_count' => 82,
                'consent_on_file' => true,
                'phone_no' => 'Lisbon Phone 3',
                'window_start' => '2026-12-19 10:15:00'
            ]
        );
        HealthcareBusinessPanelParty::query()->updateOrCreate(
            ['patient_name' => 'Healthcare Business Panel party 4 · Mateo Silva Nimbusandco · Nimbusandco'],
            [
                'patient_name' => 'Healthcare Business Panel party 4 · Mateo Silva Nimbusandco · Nimbusandco',
                'chart_no' => 'Lisbon Chart 4',
                'visit_count' => 87,
                'consent_on_file' => false,
                'phone_no' => 'Lisbon Phone 4',
                'window_start' => '2026-12-20 11:15:00'
            ]
        );
        HealthcareBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Healthcare Business Panel cash 1 · Clara Horvat Nimbusandco · Nimbusandco'],
            [
                'currency_code' => 'Healthcare Business Panel cash 1 · Clara Horvat Nimbusandco · Nimbusandco',
                'late_fee' => 1722.00,
                'issued_on' => '2026-12-17',
                'tax_amount' => 1722.00,
                'chase_on' => '2026-12-17',
                'receipt_sent' => true
            ]
        );
        HealthcareBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Healthcare Business Panel cash 2 · Soren Silva Nimbusandco · Nimbusandco'],
            [
                'currency_code' => 'Healthcare Business Panel cash 2 · Soren Silva Nimbusandco · Nimbusandco',
                'late_fee' => 1746.00,
                'issued_on' => '2026-12-18',
                'tax_amount' => 1746.00,
                'chase_on' => '2026-12-18',
                'receipt_sent' => false
            ]
        );
        HealthcareBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Healthcare Business Panel cash 3 · Petra Horvat Nimbusandco · Nimbusandco'],
            [
                'currency_code' => 'Healthcare Business Panel cash 3 · Petra Horvat Nimbusandco · Nimbusandco',
                'late_fee' => 1770.00,
                'issued_on' => '2026-12-19',
                'tax_amount' => 1770.00,
                'chase_on' => '2026-12-19',
                'receipt_sent' => true
            ]
        );
        HealthcareBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Healthcare Business Panel cash 4 · Nolan Silva Nimbusandco · Nimbusandco'],
            [
                'currency_code' => 'Healthcare Business Panel cash 4 · Nolan Silva Nimbusandco · Nimbusandco',
                'late_fee' => 1794.00,
                'issued_on' => '2026-12-20',
                'tax_amount' => 1794.00,
                'chase_on' => '2026-12-20',
                'receipt_sent' => false
            ]
        );
        HealthcareBusinessPanelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Healthcare Business Panel crew 1 · Elena Horvat Nimbusandco · Nimbusandco'],
            [
                'emergency_name' => 'Healthcare Business Panel crew 1 · Elena Horvat Nimbusandco · Nimbusandco',
                'language_name' => 'Elena Horvat Nimbusandco',
                'shift_name' => 'open',
                'hours_week' => 72,
                'review_on' => '2026-12-17',
                'overtime_ok' => true
            ]
        );
        HealthcareBusinessPanelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Healthcare Business Panel crew 2 · Jonas Silva Nimbusandco · Nimbusandco'],
            [
                'emergency_name' => 'Healthcare Business Panel crew 2 · Jonas Silva Nimbusandco · Nimbusandco',
                'language_name' => 'Jonas Silva Nimbusandco',
                'shift_name' => 'mid',
                'hours_week' => 77,
                'review_on' => '2026-12-18',
                'overtime_ok' => false
            ]
        );
        HealthcareBusinessPanelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Healthcare Business Panel crew 3 · Ines Horvat Nimbusandco · Nimbusandco'],
            [
                'emergency_name' => 'Healthcare Business Panel crew 3 · Ines Horvat Nimbusandco · Nimbusandco',
                'language_name' => 'Ines Horvat Nimbusandco',
                'shift_name' => 'close',
                'hours_week' => 82,
                'review_on' => '2026-12-19',
                'overtime_ok' => true
            ]
        );
        HealthcareBusinessPanelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Healthcare Business Panel crew 4 · Hugo Silva Nimbusandco · Nimbusandco'],
            [
                'emergency_name' => 'Healthcare Business Panel crew 4 · Hugo Silva Nimbusandco · Nimbusandco',
                'language_name' => 'Hugo Silva Nimbusandco',
                'shift_name' => 'night',
                'hours_week' => 87,
                'review_on' => '2026-12-20',
                'overtime_ok' => false
            ]
        );
        HealthcareBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Healthcare Business Panel supply 1 · Greta Horvat Nimbusandco · Nimbusandco'],
            [
                'sku_code' => 'Healthcare Business Panel supply 1 · Greta Horvat Nimbusandco · Nimbusandco',
                'contract_until' => '2026-12-17',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Horvat Nimbusandco',
                'supply_note' => 'Healthcare Business Panel supply 1 · Greta Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1744.00 EUR. It belongs on the Suppliers · Healthcare Business Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 1'
            ]
        );
        HealthcareBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Healthcare Business Panel supply 2 · Luca Silva Nimbusandco · Nimbusandco'],
            [
                'sku_code' => 'Healthcare Business Panel supply 2 · Luca Silva Nimbusandco · Nimbusandco',
                'contract_until' => '2026-12-18',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Silva Nimbusandco',
                'supply_note' => 'Healthcare Business Panel supply 2 · Luca Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1768.00 EUR. It belongs on the Suppliers · Healthcare Business Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 2'
            ]
        );
        HealthcareBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Healthcare Business Panel supply 3 · Freya Horvat Nimbusandco · Nimbusandco'],
            [
                'sku_code' => 'Healthcare Business Panel supply 3 · Freya Horvat Nimbusandco · Nimbusandco',
                'contract_until' => '2026-12-19',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Horvat Nimbusandco',
                'supply_note' => 'Healthcare Business Panel supply 3 · Freya Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1792.00 EUR. It belongs on the Suppliers · Healthcare Business Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 3'
            ]
        );
        HealthcareBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Healthcare Business Panel supply 4 · Mateo Silva Nimbusandco · Nimbusandco'],
            [
                'sku_code' => 'Healthcare Business Panel supply 4 · Mateo Silva Nimbusandco · Nimbusandco',
                'contract_until' => '2026-12-20',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Silva Nimbusandco',
                'supply_note' => 'Healthcare Business Panel supply 4 · Mateo Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1816.00 EUR. It belongs on the Suppliers · Healthcare Business Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 4'
            ]
        );
        HealthcareBusinessPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Healthcare Business Panel diary 1 · Clara Horvat Nimbusandco · Nimbusandco'],
            [
                'owner_name' => 'Healthcare Business Panel diary 1 · Clara Horvat Nimbusandco · Nimbusandco',
                'location_name' => 'Clara Horvat Nimbusandco',
                'closed_flag' => true,
                'entry_body' => 'Healthcare Business Panel diary 1 · Clara Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1755.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.',
                'severity' => 'info',
                'diary_note' => 'Healthcare Business Panel diary 1 · Clara Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1755.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.'
            ]
        );
        HealthcareBusinessPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Healthcare Business Panel diary 2 · Soren Silva Nimbusandco · Nimbusandco'],
            [
                'owner_name' => 'Healthcare Business Panel diary 2 · Soren Silva Nimbusandco · Nimbusandco',
                'location_name' => 'Soren Silva Nimbusandco',
                'closed_flag' => false,
                'entry_body' => 'Healthcare Business Panel diary 2 · Soren Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1779.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.',
                'severity' => 'watch',
                'diary_note' => 'Healthcare Business Panel diary 2 · Soren Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1779.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.'
            ]
        );
        HealthcareBusinessPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Healthcare Business Panel diary 3 · Petra Horvat Nimbusandco · Nimbusandco'],
            [
                'owner_name' => 'Healthcare Business Panel diary 3 · Petra Horvat Nimbusandco · Nimbusandco',
                'location_name' => 'Petra Horvat Nimbusandco',
                'closed_flag' => true,
                'entry_body' => 'Healthcare Business Panel diary 3 · Petra Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1803.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.',
                'severity' => 'act',
                'diary_note' => 'Healthcare Business Panel diary 3 · Petra Horvat Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1803.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.'
            ]
        );
        HealthcareBusinessPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Healthcare Business Panel diary 4 · Nolan Silva Nimbusandco · Nimbusandco'],
            [
                'owner_name' => 'Healthcare Business Panel diary 4 · Nolan Silva Nimbusandco · Nimbusandco',
                'location_name' => 'Nolan Silva Nimbusandco',
                'closed_flag' => false,
                'entry_body' => 'Healthcare Business Panel diary 4 · Nolan Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1827.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.',
                'severity' => 'stop',
                'diary_note' => 'Healthcare Business Panel diary 4 · Nolan Silva Nimbusandco · Nimbusandco is a healthcare row for Nimbusandco in Lisbon, Portugal. The amount on this row is 1827.00 EUR. It belongs on the Diary · Nimbusandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'healthcare-business-panel-open'],
            [
                'title' => 'How Nimbusandco opens Healthcare Business Panel',
                'excerpt' => 'Healthcare Business Panel at Nimbusandco is how a Lisbon clinic opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Nimbusandco in Lisbon runs Healthcare Business Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'healthcare-business-panel-monday'],
            [
                'title' => 'Healthcare Business Panel Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Healthcare Business Panel, then Money · Nimbusandco, then Diary · Nimbusandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
