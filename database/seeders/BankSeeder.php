<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Carbon\Carbon;
class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('bank_accounts')->insert([
            'bank_name'               => 'Axis Bank',
            'bank_address'            => 'Axis Bank LTD, H/1, 54 Vijay Nagar Scheme, Indore, Madhya Pradesh, India',
            'account_holder_name'     => 'Chapter Two Four Seven InfoTech PVT LTD',
            'account_holder_address'  => 'Office #611-612-613, 6th Floor, Apollo Gold Plaza, Apollo DB City, Nipania, Indore, Madhya Pradesh 452010, India',
            'account_number'          => '916020082088246',
            'ifsc_code'               => 'UTIB0001680',
            'swift_code'              => 'AXISINBB568',
            'sac_code'                => 998314, // if required you can update
            'is_active'               => 1,
            'created_at'              => Carbon::now(),
            'updated_at'              => Carbon::now(),
        ]);
    }
}
