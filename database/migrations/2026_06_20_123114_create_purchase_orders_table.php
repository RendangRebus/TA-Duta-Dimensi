<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->string('unique_code');
            $table->string('po_number')->unique();
            $table->timestamps();
            
            $table->unique(['supplier_id', 'unique_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};