<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderTransportRecord;
use App\Models\PurchaseOrderTransportParty;
use App\Models\PurchaseOrderTransportCash;
use App\Models\PurchaseOrderTransportCrew;
use App\Models\PurchaseOrderTransportSupply;
use App\Models\PurchaseOrderTransportDiary;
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
                'name' => 'Oakline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000471',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-transport.test'],
            [
                'name' => 'Mateo Silva Oakline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000004711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-transport.test'],
            [
                'name' => 'Sofia Pereira Oakline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000004712',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakline',
            'legal_name' => 'Oakline Purchase Order Transport',
            'tagline' => 'Purchase Order Transport in Buenos Aires',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '571 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000471',
            'company_email' => 'hello@purchase-order-transport.test',
            'whatsapp' => '5400000471',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'OAKL-0471',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderTransportRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Transport record 1 · Mateo Silva Oakline · Oakline'],
            [
                'po_number' => 'Purchase Order Transport record 1 · Mateo Silva Oakline · Oakline',
                'vendor_name' => 'Mateo Silva Oakline',
                'line_count' => 23,
                'lane_name' => 'Mateo Silva Oakline',
                'due_on' => '2026-12-13',
                'approved_flag' => true
            ]
        );
        PurchaseOrderTransportRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Transport record 2 · Sofia Pereira Oakline · Oakline'],
            [
                'po_number' => 'Purchase Order Transport record 2 · Sofia Pereira Oakline · Oakline',
                'vendor_name' => 'Sofia Pereira Oakline',
                'line_count' => 28,
                'lane_name' => 'Sofia Pereira Oakline',
                'due_on' => '2026-12-14',
                'approved_flag' => false
            ]
        );
        PurchaseOrderTransportRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Transport record 3 · Camila Silva Oakline · Oakline'],
            [
                'po_number' => 'Purchase Order Transport record 3 · Camila Silva Oakline · Oakline',
                'vendor_name' => 'Camila Silva Oakline',
                'line_count' => 33,
                'lane_name' => 'Camila Silva Oakline',
                'due_on' => '2026-12-15',
                'approved_flag' => true
            ]
        );
        PurchaseOrderTransportRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Transport record 4 · Andre Pereira Oakline · Oakline'],
            [
                'po_number' => 'Purchase Order Transport record 4 · Andre Pereira Oakline · Oakline',
                'vendor_name' => 'Andre Pereira Oakline',
                'line_count' => 38,
                'lane_name' => 'Andre Pereira Oakline',
                'due_on' => '2026-12-16',
                'approved_flag' => false
            ]
        );
        PurchaseOrderTransportParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Transport party 1 · Lucia Silva Oakline · Oakline'],
            [
                'account_name' => 'Purchase Order Transport party 1 · Lucia Silva Oakline · Oakline',
                'contact_name' => 'Lucia Silva Oakline',
                'credit_ok' => true,
                'owner_name' => 'Lucia Silva Oakline',
                'tax_amount' => 4200.00,
                'balance_due' => 4200.00
            ]
        );
        PurchaseOrderTransportParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Transport party 2 · Diego Pereira Oakline · Oakline'],
            [
                'account_name' => 'Purchase Order Transport party 2 · Diego Pereira Oakline · Oakline',
                'contact_name' => 'Diego Pereira Oakline',
                'credit_ok' => false,
                'owner_name' => 'Diego Pereira Oakline',
                'tax_amount' => 4224.00,
                'balance_due' => 4224.00
            ]
        );
        PurchaseOrderTransportParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Transport party 3 · Valentina Silva Oakline · Oakline'],
            [
                'account_name' => 'Purchase Order Transport party 3 · Valentina Silva Oakline · Oakline',
                'contact_name' => 'Valentina Silva Oakline',
                'credit_ok' => true,
                'owner_name' => 'Valentina Silva Oakline',
                'tax_amount' => 4248.00,
                'balance_due' => 4248.00
            ]
        );
        PurchaseOrderTransportParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Transport party 4 · Noah Pereira Oakline · Oakline'],
            [
                'account_name' => 'Purchase Order Transport party 4 · Noah Pereira Oakline · Oakline',
                'contact_name' => 'Noah Pereira Oakline',
                'credit_ok' => false,
                'owner_name' => 'Noah Pereira Oakline',
                'tax_amount' => 4272.00,
                'balance_due' => 4272.00
            ]
        );
        PurchaseOrderTransportCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Transport cash 1 · Isabella Silva Oakline · Oakline'],
            [
                'money_title' => 'Purchase Order Transport cash 1 · Isabella Silva Oakline · Oakline',
                'payer_name' => 'Isabella Silva Oakline',
                'issued_on' => '2026-12-13',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'money_note' => 'Purchase Order Transport cash 1 · Isabella Silva Oakline · Oakline is a transport row for Oakline in Buenos Aires, Argentina. The amount on this row is 4211.00 ARS. It belongs on the Money · Oakline book and is not reused by another application.'
            ]
        );
        PurchaseOrderTransportCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Transport cash 2 · Leo Pereira Oakline · Oakline'],
            [
                'money_title' => 'Purchase Order Transport cash 2 · Leo Pereira Oakline · Oakline',
                'payer_name' => 'Leo Pereira Oakline',
                'issued_on' => '2026-12-14',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'money_note' => 'Purchase Order Transport cash 2 · Leo Pereira Oakline · Oakline is a transport row for Oakline in Buenos Aires, Argentina. The amount on this row is 4235.00 ARS. It belongs on the Money · Oakline book and is not reused by another application.'
            ]
        );
        PurchaseOrderTransportCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Transport cash 3 · Maya Silva Oakline · Oakline'],
            [
                'money_title' => 'Purchase Order Transport cash 3 · Maya Silva Oakline · Oakline',
                'payer_name' => 'Maya Silva Oakline',
                'issued_on' => '2026-12-15',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'money_note' => 'Purchase Order Transport cash 3 · Maya Silva Oakline · Oakline is a transport row for Oakline in Buenos Aires, Argentina. The amount on this row is 4259.00 ARS. It belongs on the Money · Oakline book and is not reused by another application.'
            ]
        );
        PurchaseOrderTransportCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Transport cash 4 · Owen Pereira Oakline · Oakline'],
            [
                'money_title' => 'Purchase Order Transport cash 4 · Owen Pereira Oakline · Oakline',
                'payer_name' => 'Owen Pereira Oakline',
                'issued_on' => '2026-12-16',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'money_note' => 'Purchase Order Transport cash 4 · Owen Pereira Oakline · Oakline is a transport row for Oakline in Buenos Aires, Argentina. The amount on this row is 4283.00 ARS. It belongs on the Money · Oakline book and is not reused by another application.'
            ]
        );
        PurchaseOrderTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Transport crew 1 · Mateo Silva Oakline · Oakline'],
            [
                'crew_name' => 'Purchase Order Transport crew 1 · Mateo Silva Oakline · Oakline',
                'role_title' => 'Buenos Aires Role title 1',
                'hourly_rate' => 4222.00,
                'hired_on' => '2026-12-13',
                'review_on' => '2026-12-13',
                'language_name' => 'Mateo Silva Oakline'
            ]
        );
        PurchaseOrderTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Transport crew 2 · Sofia Pereira Oakline · Oakline'],
            [
                'crew_name' => 'Purchase Order Transport crew 2 · Sofia Pereira Oakline · Oakline',
                'role_title' => 'Buenos Aires Role title 2',
                'hourly_rate' => 4246.00,
                'hired_on' => '2026-12-14',
                'review_on' => '2026-12-14',
                'language_name' => 'Sofia Pereira Oakline'
            ]
        );
        PurchaseOrderTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Transport crew 3 · Camila Silva Oakline · Oakline'],
            [
                'crew_name' => 'Purchase Order Transport crew 3 · Camila Silva Oakline · Oakline',
                'role_title' => 'Buenos Aires Role title 3',
                'hourly_rate' => 4270.00,
                'hired_on' => '2026-12-15',
                'review_on' => '2026-12-15',
                'language_name' => 'Camila Silva Oakline'
            ]
        );
        PurchaseOrderTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Transport crew 4 · Andre Pereira Oakline · Oakline'],
            [
                'crew_name' => 'Purchase Order Transport crew 4 · Andre Pereira Oakline · Oakline',
                'role_title' => 'Buenos Aires Role title 4',
                'hourly_rate' => 4294.00,
                'hired_on' => '2026-12-16',
                'review_on' => '2026-12-16',
                'language_name' => 'Andre Pereira Oakline'
            ]
        );
        PurchaseOrderTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Transport supply 1 · Lucia Silva Oakline · Oakline'],
            [
                'supplier_name' => 'Purchase Order Transport supply 1 · Lucia Silva Oakline · Oakline',
                'item_name' => 'Lucia Silva Oakline',
                'last_cost' => 4233.00,
                'lead_days' => 23,
                'next_delivery' => '2026-12-13',
                'preferred' => true
            ]
        );
        PurchaseOrderTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Transport supply 2 · Diego Pereira Oakline · Oakline'],
            [
                'supplier_name' => 'Purchase Order Transport supply 2 · Diego Pereira Oakline · Oakline',
                'item_name' => 'Diego Pereira Oakline',
                'last_cost' => 4257.00,
                'lead_days' => 28,
                'next_delivery' => '2026-12-14',
                'preferred' => false
            ]
        );
        PurchaseOrderTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Transport supply 3 · Valentina Silva Oakline · Oakline'],
            [
                'supplier_name' => 'Purchase Order Transport supply 3 · Valentina Silva Oakline · Oakline',
                'item_name' => 'Valentina Silva Oakline',
                'last_cost' => 4281.00,
                'lead_days' => 33,
                'next_delivery' => '2026-12-15',
                'preferred' => true
            ]
        );
        PurchaseOrderTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Transport supply 4 · Noah Pereira Oakline · Oakline'],
            [
                'supplier_name' => 'Purchase Order Transport supply 4 · Noah Pereira Oakline · Oakline',
                'item_name' => 'Noah Pereira Oakline',
                'last_cost' => 4305.00,
                'lead_days' => 38,
                'next_delivery' => '2026-12-16',
                'preferred' => false
            ]
        );
        PurchaseOrderTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Transport diary 1 · Isabella Silva Oakline · Oakline'],
            [
                'entry_title' => 'Purchase Order Transport diary 1 · Isabella Silva Oakline · Oakline',
                'happened_on' => '2026-12-13',
                'location_name' => 'Isabella Silva Oakline',
                'witness_name' => 'Isabella Silva Oakline',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'cost_impact' => 4244.00
            ]
        );
        PurchaseOrderTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Transport diary 2 · Leo Pereira Oakline · Oakline'],
            [
                'entry_title' => 'Purchase Order Transport diary 2 · Leo Pereira Oakline · Oakline',
                'happened_on' => '2026-12-14',
                'location_name' => 'Leo Pereira Oakline',
                'witness_name' => 'Leo Pereira Oakline',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'cost_impact' => 4268.00
            ]
        );
        PurchaseOrderTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Transport diary 3 · Maya Silva Oakline · Oakline'],
            [
                'entry_title' => 'Purchase Order Transport diary 3 · Maya Silva Oakline · Oakline',
                'happened_on' => '2026-12-15',
                'location_name' => 'Maya Silva Oakline',
                'witness_name' => 'Maya Silva Oakline',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'cost_impact' => 4292.00
            ]
        );
        PurchaseOrderTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Transport diary 4 · Owen Pereira Oakline · Oakline'],
            [
                'entry_title' => 'Purchase Order Transport diary 4 · Owen Pereira Oakline · Oakline',
                'happened_on' => '2026-12-16',
                'location_name' => 'Owen Pereira Oakline',
                'witness_name' => 'Owen Pereira Oakline',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'cost_impact' => 4316.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-transport-open'],
            [
                'title' => 'How Oakline opens Purchase Order Transport',
                'excerpt' => 'Oakline\'s Purchase Order Transport is the transport record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Oakline in Buenos Aires runs Purchase Order Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-transport-monday'],
            [
                'title' => 'Purchase Order Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Purchase Order Transport, then Money · Oakline, then Diary · Oakline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
