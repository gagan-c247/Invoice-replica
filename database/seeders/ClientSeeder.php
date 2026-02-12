<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clients')->insert([
            [
                'name' => 'Acme Corporation',
                'business_number' => 'BN-ACME-001',
                'email' => 'contact@acme.com',
                'phone' => '1234567890',
                'address' => '123 Main Street, New York, NY 10001, USA',
                'status' => 'active',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Globex Solutions',
                'business_number' => 'BN-GLOBEX-002',
                'email' => 'info@globex.com',
                'phone' => '9876543210',
                'address' => '456 Tech Park, California, CA 94000, USA',
                'status' => 'active',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
