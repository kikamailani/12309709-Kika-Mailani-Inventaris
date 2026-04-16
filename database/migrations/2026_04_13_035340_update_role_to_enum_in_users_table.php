<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE users SET role = 'staff' WHERE role NOT IN ('admin','staff')");

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','staff') NOT NULL DEFAULT 'staff'");
    }

    public function down(): void
    {

        DB::statement("ALTER TABLE users MODIFY role VARCHAR(255) NOT NULL");
    }
};
