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
        Schema::table('bank_accounts', function (Blueprint $table) {
            // Add new columns
            $table->string('sac_code')->nullable()->after('ifsc_code');
            $table->text('account_holder_address')->nullable()->after('account_holder_name');
            $table->text('bank_address')->nullable()->after('bank_name');
            
            // Remove is_default column
            $table->dropColumn('is_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['sac_code', 'account_holder_address', 'bank_address']);
            
            // Restore is_default column
            $table->boolean('is_default')->default(false)->after('ifsc_code');
        });
    }
};
