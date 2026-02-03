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
       Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id');
            $table->string('project_code')->unique();
            $table->string('project_name');
            $table->text('description')->nullable();

            $table->enum('status', ['active','inactive','archived'])->default('active');
            $table->enum('billing_type', ['one_time','recurring']);
            $table->string('default_sac_code')->nullable();
            $table->string('default_currency')->default('USD');
            $table->unsignedTinyInteger('billing_day_of_month')->nullable();
            $table->boolean('auto_generate_invoice')->default(false);
            $table->string('last_invoiced_month')->nullable();


            // $table->boolean('is_billable')->default(true);
            // $table->boolean('is_locked')->default(false);

            $table->foreignId('created_by')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
