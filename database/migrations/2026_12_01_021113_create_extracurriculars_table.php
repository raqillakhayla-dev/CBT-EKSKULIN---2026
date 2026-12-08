<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('extracurriculars', function (Blueprint $table) {
    $table->id();
    $table->string('nama_ekskul');
    $table->string('nama_pembina');
    $table->text('deskripsi')->nullable();
    $table->string('hari', 20)->nullable();
    $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extracurriculars');
    }
};
