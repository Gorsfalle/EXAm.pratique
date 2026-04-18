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
        Schema::create('utilisation', function (Blueprint $table) {
            $table->string('matricule');
            $table->string('codeSal');
            $table->date('dateDebutUtilisation')->nullable();
            $table->date('dateFinUtilisation')->nullable();
            $table->foreign('matricule')->references('matricule')->on('voiture')->cascadeOnDelete();
            $table->foreign('codeSal')->references('codeSal')->on('salarie')->cascadeOnDelete();
            $table->primary(['matricule', 'codeSal']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisation');
    }
};
