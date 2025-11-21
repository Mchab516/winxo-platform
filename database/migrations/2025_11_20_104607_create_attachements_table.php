<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();

            // Lien avec une tâche
            $table->foreignId('task_id')
                ->nullable()
                ->constrained('tasks')
                ->cascadeOnDelete();

            // Lien avec un commentaire (optionnel)
            $table->foreignId('task_comment_id')
                ->nullable()
                ->constrained('task_comments')
                ->cascadeOnDelete();

            // Lien avec l'historique (optionnel)
            $table->foreignId('task_history_id')
                ->nullable()
                ->constrained('task_histories')
                ->cascadeOnDelete();

            // Nom du fichier enregistré
            $table->string('filename');

            // URL ou chemin vers le fichier
            $table->string('path');

            // Type MIME (image/png, pdf, etc.)
            $table->string('mime_type')->nullable();

            // Taille du fichier
            $table->integer('size')->nullable();

            // Uploadé par ?
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
