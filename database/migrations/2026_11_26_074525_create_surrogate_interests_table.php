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
        Schema::create('surrogate_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intended_parent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('surrogate_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['intended_parent_id', 'surrogate_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surrogate_interests');
    }
};
