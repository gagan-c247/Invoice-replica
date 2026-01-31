<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $clients = DB::table('clients')->pluck('id');

        DB::table('projects')->insert([
            [
                'id' => Str::uuid(),
                'client_id' => $clients[0],
                'project_code' => 'PROJ-001',
                'project_name' => 'Website Development',
                'description' => 'Monthly website maintenance',
                'status' => 'active',
                'billing_type' => 'recurring',
                'default_sac_code' => '998314',
                'default_currency' => 'USD',
                'billing_day_of_month' => 5,
                'auto_generate_invoice' => true,
                'is_billable' => true,
                'is_locked' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'client_id' => $clients[1],
                'project_code' => 'PROJ-002',
                'project_name' => 'Mobile App Support',
                'description' => 'One-time support invoice',
                'status' => 'active',
                'billing_type' => 'one_time',
                'default_sac_code' => '998316',
                'default_currency' => 'USD',
                'is_billable' => true,
                'is_locked' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
