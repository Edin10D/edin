<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('franchises', function (Blueprint $t) {
            $t->id();
            $t->string('nom');
            $t->string('email')->unique();
            $t->string('telephone')->nullable();
            $t->text('adresse')->nullable();
            $t->date('date_signature')->nullable();
            $t->decimal('droit_entree', 10, 2)->default(50000);
            $t->decimal('chiffre_affaires', 12, 2)->default(0);
            $t->boolean('actif')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('franchises');
    }
};
