<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign(['program_kursus_id']);
            $table->dropForeign(['pengajar_id']);
            $table->dropColumn(['program_kursus_id', 'pengajar_id', 'jadwal', 'kapasitas']);
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('program_kursus_id')->nullable()->constrained('program_kursuses')->onDelete('cascade')->after('nama_kelas');
            $table->foreignId('pengajar_id')->nullable()->constrained('pengajars')->onDelete('cascade')->after('program_kursus_id');
            $table->string('jadwal')->nullable()->after('pengajar_id');
            $table->integer('kapasitas')->default(20)->after('jadwal');
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign(['program_kursus_id']);
            $table->dropForeign(['pengajar_id']);
            $table->dropColumn(['program_kursus_id', 'pengajar_id', 'jadwal', 'kapasitas']);
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('program_kursus_id')->constrained('program_kursuses')->onDelete('cascade');
            $table->foreignId('pengajar_id')->nullable()->constrained('pengajars')->onDelete('set null');
            $table->string('jadwal');
            $table->integer('kapasitas')->default(0);
        });
    }
};
