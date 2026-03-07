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
        Schema::table('tickets', function (Blueprint $table) {
            // Change the column to a simple string to accept ANY status we want
            // (Note: We use 'change()' which requires the doctrine/dbal package,
            // but for simplicity, we can just drop and re-add if you don't have existing data you care about.
            // Since you do have data, let's try the raw SQL approach which is safer/easier here.)

            // This raw command works for MySQL/MariaDB to remove the "Enum" restriction
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status VARCHAR(255) DEFAULT 'open'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            //
        });
    }
};
