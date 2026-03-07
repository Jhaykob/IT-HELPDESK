<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // 1. Efficiency Metrics
            $table->timestamp('first_response_at')->nullable()->after('resolved_at'); // Tracks FRT
            $table->integer('reopen_count')->default(0)->after('first_response_at'); // Tracks "Bounce back" tickets

            // 2. CSAT (Customer Satisfaction)
            $table->tinyInteger('csat_rating')->nullable()->after('reopen_count'); // 1 to 5 Stars
            $table->text('csat_comment')->nullable()->after('csat_rating');        // Qualitative Feedback
            $table->timestamp('csat_submitted_at')->nullable()->after('csat_comment');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'first_response_at',
                'reopen_count',
                'csat_rating',
                'csat_comment',
                'csat_submitted_at'
            ]);
        });
    }
};
