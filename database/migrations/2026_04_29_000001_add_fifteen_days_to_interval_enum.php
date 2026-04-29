<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return; // Enum constraints vary by DB; this migration only targets MySQL/MariaDB.
        }

        // Add 'fifteen_days' to the existing invoices.interval ENUM without changing existing values.
        DB::statement(
            "ALTER TABLE invoices MODIFY `interval` ENUM('daily','weekly','monthly','yearly','fifteen_days') NULL DEFAULT 'daily'"
        );
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement(
            "ALTER TABLE invoices MODIFY `interval` ENUM('daily','weekly','monthly','yearly') NULL DEFAULT 'daily'"
        );
    }
};

