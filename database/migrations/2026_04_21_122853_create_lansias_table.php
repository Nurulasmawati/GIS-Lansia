<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lansias', function (Blueprint $table) {

    $table->id();

    $table->string('nik');
    $table->string('nama');
    $table->string('umur');
    $table->string('alamat');
    $table->string('latitude');
    $table->string('longitude');

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('lansias');
    }
};