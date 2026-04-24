<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->json('invoice_items');
            $table->enum('invoice_type',['one-time','recurring'])->default('one-time');
            $table->enum('interval', ['daily', 'weekly', 'monthly', 'yearly'])
                  ->nullable()
                  ->default('daily');
            $table->json('recurrence')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
