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
        Schema::create('camions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('franchise_id')->constrained('franchises')->cascadeOnDelete();
            $t->string('immatriculation')->unique();
            $t->string('marque')->nullable();
            $t->string('modele')->nullable();
            $t->integer('kilometrage')->default(0);
            $t->enum('etat', ['en_service', 'en_panne', 'en_maintenance'])->default('en_service');
            $t->date('date_derniere_revision')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camions');
    }
};
