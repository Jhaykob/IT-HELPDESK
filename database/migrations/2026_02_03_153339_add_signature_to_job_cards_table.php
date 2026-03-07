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
        Schema::table('job_cards', function (Blueprint $table) {
            $table->string('signature_url')->nullable(); // Path to the image
            $table->timestamp('signed_at')->nullable();  // When they signed
        });
    }

    public function down()
    {
        Schema::table('job_cards', function (Blueprint $table) {
            $table->dropColumn(['signature_url', 'signed_at']);
        });
    }
};
