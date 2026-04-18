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
        Schema::create('salarie', function (Blueprint $table) {
            $table->string('codeSal')->primary();
            $table->string('nomSal');
            $table->string('prenomSal');
            $table->date('dateNaissance');
            $table->date('dateEmbauche');
            $table->string('fonction');
            $table->string('codeSer')->nullable();
            $table->foreign('codeSer')->references('codeSer')->on('service')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salarie');
    }
};
