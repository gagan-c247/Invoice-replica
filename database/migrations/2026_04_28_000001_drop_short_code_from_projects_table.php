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
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'short_code')) {
                // Drop unique index first (name may vary by DB driver, so use columns).
                try {
                    $table->dropUnique(['short_code']);
                } catch (\Throwable $e) {
                    // Ignore if it doesn't exist / name differs.
                }

                $table->dropColumn('short_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'short_code')) {
                $table->string('short_code', 8)->nullable()->unique()->after('project_code');
            }
        });
    }
};

