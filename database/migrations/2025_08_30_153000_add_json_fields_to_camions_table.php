<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            $table->json('emplacements')->nullable()->after('date_derniere_revision');
            $table->json('entretiens')->nullable()->after('emplacements');
        });
    }

    public function down(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            $table->dropColumn(['emplacements', 'entretiens']);
        });
    }
};
