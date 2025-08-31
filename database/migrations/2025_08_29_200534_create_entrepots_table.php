<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('entrepots', function (Blueprint $t) {
            $t->id();
            $t->string('nom');
            $t->string('adresse')->nullable();
            $t->string('ville')->nullable();
            $t->string('code_postal', 10)->nullable();
            $t->string('telephone')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('entrepots');
    }
};
