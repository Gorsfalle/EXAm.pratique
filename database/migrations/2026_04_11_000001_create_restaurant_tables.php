<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serveurs', function (Blueprint $table) {
            $table->id();
            $table->date('date_embauche');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('plats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories')->cascadeOnDelete();
            $table->string('intitule');
            $table->text('description');
            $table->decimal('prix', 10, 2);
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('composants', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->timestamps();
        });

        Schema::create('composant_plat', function (Blueprint $table) {
            $table->foreignId('composant_id')->constrained('composants')->cascadeOnDelete();
            $table->foreignId('plat_id')->constrained('plats')->cascadeOnDelete();
            $table->integer('quantite');
            $table->string('unite');
            $table->primary(['composant_id', 'plat_id']);                       
        });

        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('serveur_id')->constrained('serveurs')->cascadeOnDelete();
            $table->integer('numero_table')->nullable();
            $table->enum('etat', ['en cours', 'terminé', 'servi', 'emporté'])->default('en cours');
            $table->boolean('paye')->default(false);
            $table->timestamps();
        });

        Schema::create('commande_plat', function (Blueprint $table) {
            $table->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
            $table->foreignId('plat_id')->constrained('plats')->cascadeOnDelete();
            $table->integer('nombre')->unsigned()->default(1);
            $table->primary(['commande_id', 'plat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commande_plat');
        Schema::dropIfExists('commandes');
        Schema::dropIfExists('composant_plat');
        Schema::dropIfExists('composants');
        Schema::dropIfExists('plats');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('serveurs');
    }
};
