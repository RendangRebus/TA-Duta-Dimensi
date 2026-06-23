<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('material_name', 150);
            $table->enum('dimensi', ['Dimensi', 'THK', 'Diameter'])->default('Dimensi');
            $table->decimal('thk', 10, 2)->default(0.00)->nullable();
            $table->decimal('diameter', 10, 2)->default(0.00)->nullable();
            $table->enum('satuan_ukur', ['mm', 'cm', 'm', 'inch'])->default('mm');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};