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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); // Secure public ID
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The creator
            $table->foreignId('category_id')->constrained();
            $table->string('title');
            $table->text('message'); // The initial issue description
            $table->string('priority')->default('low'); // low, medium, high
            $table->string('status')->default('open'); // open, closed
            $table->boolean('is_resolved')->default(false);
            $table->foreignId('assigned_to')->nullable()->constrained('users'); // Assigned Agent
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
