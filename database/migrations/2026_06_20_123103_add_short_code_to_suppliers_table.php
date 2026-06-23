<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('short_code', 5)->nullable()->after('id');
        });

        DB::statement("UPDATE suppliers SET short_code = LEFT(UPPER(supplier_name), 3) WHERE short_code IS NULL");

        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('short_code', 5)->nullable(false)->unique()->change();
            $table->dropColumn('supplier_code');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('supplier_code')->nullable();
            $table->dropUnique(['short_code']);
            $table->dropColumn('short_code');
        });
    }
};