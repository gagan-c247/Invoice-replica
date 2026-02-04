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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id');
            $table->foreignId('client_id');
            $table->foreignId('project_id');

            $table->string('invoice_number')->unique();
            $table->string('invoice_title');
            $table->date('invoice_date');

            $table->string('sac_code')->nullable();
            $table->string('currency')->default('USD');

            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount', 12, 2)->nullable()->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->text('amount_in_words');
            $table->text('note')->nullable();

            $table->enum('status', ['draft','sent','approved','paid'])->default('draft');

            $table->boolean('is_recurring')->default(false);
            $table->unsignedTinyInteger('billing_day')->nullable();

            $table->json('bank_snapshot');
            $table->json('client_snapshot');
            $table->json('project_snapshot');

            $table->date('next_recurring_date')->nullable();

            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->foreignId('created_by')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
