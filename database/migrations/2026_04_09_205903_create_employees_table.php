<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->id(); // PK
        $table->string('nom');
        $table->string('email')->unique();
        $table->string('poste');
        $table->decimal('salaire', 10, 2);
        $table->enum('statut', ['actif', 'inactif'])->default('actif');
        $table->timestamps();
    });
}

    
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};




