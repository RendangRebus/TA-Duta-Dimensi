<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('invites', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('phone_number', 20);
            $table->string('token', 64)->unique();
            $table->string('role')->default('user');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('invites');
    }
};