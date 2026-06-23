<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hapus tabel purchase_orders eksperimen sebelumnya
        Schema::dropIfExists('purchase_orders');

        // 2. Perbaiki tabel suppliers
        Schema::table('suppliers', function (Blueprint $table) {
            // Tambahkan kembali supplier_code jika belum ada
            if (!Schema::hasColumn('suppliers', 'supplier_code')) {
                $table->string('supplier_code')->nullable()->after('id');
            }
        });

        // 3. Pindahkan data short_code ke supplier_code (jika ada) dan hapus short_code
        if (Schema::hasColumn('suppliers', 'short_code')) {
            DB::statement('UPDATE suppliers SET supplier_code = short_code');
            
            Schema::table('suppliers', function (Blueprint $table) {
                $table->dropColumn('short_code');
            });
        }

        // 4. Set supplier_code menjadi unik agar tidak bentrok
        if (Schema::hasColumn('suppliers', 'supplier_code')) {
            // Jika ada nilai kosong/null, isi dengan format sementara agar tidak error saat di-unique
            DB::statement('UPDATE suppliers SET supplier_code = CONCAT("SUP-", id) WHERE supplier_code IS NULL OR supplier_code = ""');
            
            Schema::table('suppliers', function (Blueprint $table) {
                try {
                    $table->string('supplier_code')->unique()->change();
                } catch (\Exception $e) {
                    // Abaikan jika sudah unique
                }
            });
        }
    }

    public function down(): void
    {
        // 
    }
};