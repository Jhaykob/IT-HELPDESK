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
        Schema::table('tickets', function (Blueprint $table) {
            // Only add 'assigned_to' if it doesn't exist yet
            if (!Schema::hasColumn('tickets', 'assigned_to')) {
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            }

            // Add resolved_at for our auto-close timer
            if (!Schema::hasColumn('tickets', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable();
            }
        });

        // Pivot table for multiple collaborators
        if (!Schema::hasTable('ticket_collaborators')) {
            Schema::create('ticket_collaborators', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop the child table first to release the foreign key lock on 'tickets'
        Schema::dropIfExists('ticket_collaborators');

        // 2. Drop the columns we added to tickets
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'assigned_to')) {
                $table->dropForeign(['assigned_to']); // Drop the constraint
                $table->dropColumn('assigned_to');    // Drop the column
            }

            if (Schema::hasColumn('tickets', 'resolved_at')) {
                $table->dropColumn('resolved_at');
            }
        });
    }
};
