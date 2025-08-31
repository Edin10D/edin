<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::table('franchises', function (Blueprint $table) {
            $table->foreignId('entrepot_id')->nullable()->constrained('entrepots')->nullOnDelete();
        });
    }
    
    public function down(): void {
        Schema::table('franchises', function (Blueprint $table) {
            $table->dropConstrainedForeignId('entrepot_id');
        });
    }    
};
