<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('part_numbers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incoming_material_id');
            $table->string('part_number', 50)->unique();
            $table->enum('status', ['available', 'processed', 'split'])->default('available');
            $table->timestamps();

            $table->foreign('incoming_material_id')
                ->references('id')->on('incoming_materials')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_numbers');
    }
};