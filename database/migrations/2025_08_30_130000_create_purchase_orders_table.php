<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('franchise_id')->constrained('franchises')->cascadeOnDelete();
            $t->date('ordered_at')->nullable();
            $t->enum('status', ['draft', 'validated', 'cancelled'])->default('draft');
            $t->json('lines')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
