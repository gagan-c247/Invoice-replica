<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $projects = DB::table('projects')->get();
        $clients  = DB::table('clients')->get();

        foreach ([0, 1] as $index) {
            $invoiceId = Str::uuid();

            DB::table('invoices')->insert([
                'id' => $invoiceId,
                'project_id' => $projects[$index]->id,
                'client_id' => $clients[$index]->id,
                'invoice_number' => 'INV-2026-00' . ($index + 1),
                'invoice_title' => now()->format('F Y'),
                'invoice_date' => now()->toDateString(),
                'invoice_month' => now()->format('Y-m'),
                'sac_code' => '998314',
                'currency' => 'USD',
                'subtotal' => 1000,
                'total_amount' => 1000,
                'amount_in_words' => 'One Thousand Dollars Only',
                'note' => 'excluding transaction charges',
                'status' => 'approved',

                'bank_snapshot' => json_encode([
                    'bank_name' => 'ABC Bank',
                    'account_number' => 'XXXX1234',
                ]),
                'client_snapshot' => json_encode([
                    'name' => $clients[$index]->name ?? $clients[$index]->organization_name ?? null,
                    'address' => $clients[$index]->address ?? null,
                    'email' => $clients[$index]->email ?? null,
                    'phone' => $clients[$index]->phone ?? null,
                ]),
                'project_snapshot' => json_encode([
                    'project_name' => $projects[$index]->project_name,
                ]),

                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('invoice_items')->insert([
                'id' => Str::uuid(),
                'invoice_id' => $invoiceId,
                'description' => 'Development Services',
                'amount' => 1000,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
