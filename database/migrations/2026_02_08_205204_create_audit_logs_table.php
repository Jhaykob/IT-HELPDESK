<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // Allows this table to link to Tickets OR Job Cards
            $table->morphs('auditable');

            $table->string('action');               // e.g. 'Status Update'
            $table->text('description')->nullable(); // e.g. 'Changed status to closed'
            $table->json('metadata')->nullable();   // Technical details {old: 1, new: 2}

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
