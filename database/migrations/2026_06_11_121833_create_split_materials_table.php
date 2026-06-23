<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('split_materials', function (Blueprint $table) {
            $table->id();
            
            // Relasi
            $table->foreignId('incoming_material_id')->constrained('incoming_materials')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Input Manual dari User (Berdasarkan PO/Sertifikat)
            $table->string('part_number'); 
            
            // Parameter Potong
            $table->string('split_method'); // 'length' atau 'width'
            $table->decimal('cut_value', 10, 2);
            $table->integer('cut_qty');
            $table->decimal('kerf', 8, 2)->default(0);
            
            // Kalkulasi Sisa
            $table->decimal('remnant', 10, 2); 
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('split_materials');
    }
};