<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('mtf_forms', function (Blueprint $table) {
            // Tambah kolom no_drawing setelah material_id
            $table->string('no_drawing')->nullable()->after('material_id');
        });
    }

    public function down()
    {
        Schema::table('mtf_forms', function (Blueprint $table) {
            $table->dropColumn('no_drawing');
        });
    }
};