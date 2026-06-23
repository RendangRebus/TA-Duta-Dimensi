<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mtf_forms', function (Blueprint $table) {
            $table->id();
            $table->string('pe_number');
            $table->foreignId('part_number_id')->constrained('part_numbers')->onDelete('cascade');
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->string('dimensi'); // Disimpan sebagai snapshot dimensi saat transfer
            $table->integer('qty');
            $table->enum('department', ['Turning', 'CNC Milling', 'Milling Manual']);
            $table->string('car_no')->nullable();
            $table->text('remark')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mtf_forms');
    }
};