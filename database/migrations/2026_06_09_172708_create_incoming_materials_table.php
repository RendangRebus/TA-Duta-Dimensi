<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_materials', function (Blueprint $table) {
            $table->id();
            
            // ── Auto Generated & Audit Trail ──
            $table->string('serial_number')->unique(); 
            $table->foreignId('user_id')->constrained('users'); // Mengambil nama penginput otomatis
            
            // ── Data Relasi Master ──
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            
            // ── Data Transaksi ──
            $table->date('tanggal');
            $table->string('po_number');
            $table->enum('precision_oil_gas', ['precision', 'oil_gas']);
            $table->enum('dimensi_type', ['diameter', 'thickness'])->nullable();
            
            // ── Qty, Unit, dan Lokasi ──
            $table->integer('qty');
            $table->string('unit');
            $table->string('rack_no');
            $table->decimal('price', 15, 2)->nullable();
            
            // ── Kondisional Diameter ──
            $table->decimal('diameter', 10, 2)->nullable();
            $table->decimal('diameter_length', 10, 2)->nullable();
            $table->string('diameter_uom')->nullable();
            
            // ── Kondisional Thickness ──
            $table->decimal('thickness', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('thickness_length', 10, 2)->nullable();
            $table->string('thickness_uom')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_materials');
    }
};