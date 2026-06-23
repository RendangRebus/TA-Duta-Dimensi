<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('incoming_forms', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique(); // S/N Auto
            $table->date('date');
            $table->string('po_number');
            
            // Relasi ke Master Material & Supplier
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            
            $table->enum('precision_oil_gas', ['Precision/Oil&gas', 'Precision', 'Oil&gas']);
            $table->enum('dimension_type', ['Dimensi', 'THK', 'Ø'])->default('Dimensi');
            
            // Field Kondisional (Nullable)
            $table->decimal('thickness', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('diameter', 8, 2)->nullable();
            
            $table->integer('qty'); // Secara sistem selalu 1 (dipecah per baris)
            $table->enum('unit', ['Satuan', 'Pcs'])->default('Satuan');
            $table->string('rack_no', 4);
            $table->decimal('price', 15, 2)->nullable()->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('incoming_forms');
    }
};