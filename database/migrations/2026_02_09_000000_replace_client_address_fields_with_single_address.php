<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->text('address')->nullable()->after('phone');
        });

        // Migrate existing data: combine old address fields into single address
        DB::table('clients')->orderBy('id')->chunk(100, function ($clients) {
            foreach ($clients as $client) {
                $parts = array_filter([
                    $client->address_line_1 ?? null,
                    $client->address_line_2 ?? null,
                    $client->city ?? null,
                    $client->state ?? null,
                    $client->country ?? null,
                    $client->postal_code ?? null,
                ]);
                $address = implode(', ', $parts) ?: null;
                DB::table('clients')->where('id', $client->id)->update(['address' => $address]);
            }
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'address_line_1',
                'address_line_2',
                'city',
                'state',
                'country',
                'postal_code',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('address_line_1')->nullable()->after('phone');
            $table->string('address_line_2')->nullable()->after('address_line_1');
            $table->string('city')->nullable()->after('address_line_2');
            $table->string('state')->nullable()->after('city');
            $table->string('country')->nullable()->after('state');
            $table->string('postal_code')->nullable()->after('country');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('address');
        });
    }
};
