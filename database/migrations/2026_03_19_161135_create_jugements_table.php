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
        Schema::create('jugements', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('affaire_id')->nullable();
            $table->bigInteger('juge_id')->nullable();
            $table->date('date_jugement');
            $table->text('decision');
            $table->text('resume')->nullable();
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
        Schema::dropIfExists('jugements');
    }
};
