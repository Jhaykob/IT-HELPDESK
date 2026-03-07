<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('job_cards', function (Blueprint $table) {
            $table->id();

            // 1. Linking & Ownership
            // If ticket_id is null, it's a "Standalone" job. If set, it's "Linked".
            $table->foreignId('ticket_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('users'); // Who is doing the work?

            // 2. The Header
            $table->string('title');
            $table->string('priority')->default('Standard'); // Critical, Standard, Low
            $table->string('status')->default('Assigned');   // Assigned, In Progress, Pending Parts, Completed

            // 3. The Target (Where/What)
            $table->string('location')->nullable();    // e.g. "Server Room B"
            $table->string('device_name')->nullable(); // e.g. "HR-LAPTOP-04"

            // 4. The Execution (How)
            $table->text('scope_of_work');      // The technical instructions
            $table->text('technician_notes')->nullable(); // Notes added during the job
            $table->json('checklist')->nullable();        // JSON list of checkboxes
            $table->text('materials_used')->nullable();   // Simple text list of parts

            // 5. Time Tracking
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_cards');
    }
};
