<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('part_numbers', function (Blueprint $table) {
            // Menambahkan kolom pencatatan Stock Card dengan nilai default
            // Asumsi: Saat P/N pertama kali dibuat dari Incoming, nilainya adalah 1
            $table->integer('incoming')->default(1)->after('status');
            $table->integer('issuing')->default(0)->after('incoming');
            $table->integer('mtf')->default(0)->after('issuing');
            $table->integer('balance')->default(1)->after('mtf');
        });
    }

    public function down()
    {
        Schema::table('part_numbers', function (Blueprint $table) {
            // Rollback jika terjadi kesalahan
            $table->dropColumn(['incoming', 'issuing', 'mtf', 'balance']);
        });
    }
};