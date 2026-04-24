<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('categorie');
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance']);
            $table->string('duree');
            $table->enum('prix_type', ['gratuit', 'payant'])->default('gratuit');
            $table->decimal('prix', 10, 2)->nullable();
            $table->foreignId('formateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('formateur_nom')->nullable();
            $table->enum('statut', ['en_cours', 'suspendue', 'terminee'])->default('en_cours');
            $table->timestamp('date_debut')->nullable();
            $table->timestamp('date_suspension')->nullable();
            $table->timestamp('date_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
