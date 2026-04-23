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
        Schema::create('texte_juridiques', function (Blueprint $table) {
            $table->id();
            $table->enum('type', [
                'loi',
                'decret',
                'arrete',
                'ordonnance',
                'refere'
            ]);
            $table->string('numero')->nullable();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->date('date_publication')->nullable();
            $table->string('fichier_pdf')->nullable();
            $table->integer('etat')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('texte_juridiques');
    }
};
