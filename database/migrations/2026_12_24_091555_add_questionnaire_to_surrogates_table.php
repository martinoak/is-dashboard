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
        Schema::table('surrogates', function (Blueprint $table) {
            $table->text('questionnaire')->nullable();
            $table->timestamp('questionnaire_submitted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surrogates', function (Blueprint $table) {
            $table->dropColumn(['questionnaire', 'questionnaire_submitted_at']);
        });
    }
};
