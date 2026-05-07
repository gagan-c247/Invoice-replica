<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Hidden reference column: stores AES-256-GCM encrypted invoice_number.
            // Column name is intentionally non-descriptive.
            $table->text('ref_token')->nullable()->after('invoice_number');

            // Decimal columns must become text to store encrypted strings.
            $table->text('subtotal')->change();
            $table->text('discount')->nullable()->change();
            $table->text('total_amount')->change();

            // MySQL json columns validate JSON — encrypted strings are not valid JSON.
            $table->longText('bank_snapshot')->change();
            $table->longText('client_snapshot')->change();
            $table->longText('project_snapshot')->change();
            $table->longText('invoice_items')->nullable()->change();

            // String columns that may exceed varchar limit after encryption.
            $table->text('invoice_title')->change();
            $table->text('discount_note')->nullable()->change();
            $table->text('email_subject')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('ref_token');

            $table->decimal('subtotal', 12, 2)->change();
            $table->decimal('discount', 12, 2)->nullable()->default(0)->change();
            $table->decimal('total_amount', 12, 2)->change();

            $table->json('bank_snapshot')->change();
            $table->json('client_snapshot')->change();
            $table->json('project_snapshot')->change();
            $table->json('invoice_items')->nullable()->change();

            $table->string('invoice_title')->change();
            $table->string('discount_note', 100)->nullable()->change();
            $table->string('email_subject')->nullable()->change();
        });
    }
};
