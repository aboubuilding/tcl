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
        Schema::create('affaires', function (Blueprint $table) {
            $table->id();
            $table->string('num_dossier')->unique();
            $table->bigInteger('type_affaires_id')->nullable();
            $table->string('demandeur');
            $table->string('defendeur');
            $table->date('date_depot');
            $table->enum('statut', [
                'en cours',
                'jugee',
                'archivee'
            ])->default('en cours');
            $table->integer('etat')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affaires');
    }
};
