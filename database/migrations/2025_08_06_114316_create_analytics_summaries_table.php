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
        Schema::create('analytics_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('event_type');
            $table->integer('daily_count')->default(0);
            $table->date('date');
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['event_type', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_summaries');
    }
};
