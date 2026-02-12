<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actions', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creator_id')->constrained('users')->cascadeOnDelete();

            // Informations principales
            $table->string('title');
            $table->text('description')->nullable();

            // Priorité
            $table->enum('priority', ['low', 'normal', 'high', 'critical'])->default('normal');

            // Statut
            $table->enum('status', [
                'not_started',
                'in_progress',
                'paused',
                'late',
                'completed',
            ])->default('not_started');

            // Dates
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->date('end_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actions');
    }
};

