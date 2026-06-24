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
        Schema::table('program_kursuses', function (Blueprint $table) {
            $table->string('nama_program')->nullable();
            $table->string('harga')->nullable();
            $table->text('deskripsi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('program_kursuses', function (Blueprint $table) {
            $table->dropColumn(['nama_program', 'harga', 'deskripsi']);
        });
    }
};
