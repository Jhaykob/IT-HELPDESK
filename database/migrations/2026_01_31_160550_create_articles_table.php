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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content'); // The main body of the article
            $table->boolean('is_published')->default(false); // Draft vs Published
            $table->foreignId('user_id')->constrained(); // The author (Admin)
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); // Hardware/Software
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
