<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // KOSONGKAN SAJA. 
        // Karena kolom phone_number sudah ada di database, kita lewati prosesnya.
    }

    public function down()
    {
        Schema::table('invites', function (Blueprint $table) {
            $table->dropColumn('phone_number');
        });
    }
};