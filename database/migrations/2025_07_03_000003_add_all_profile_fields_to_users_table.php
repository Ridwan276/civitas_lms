<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nik')) $table->string('nik')->nullable();
            if (!Schema::hasColumn('users', 'npwp')) $table->string('npwp')->nullable();
            if (!Schema::hasColumn('users', 'nim')) $table->string('nim')->nullable();
            if (!Schema::hasColumn('users', 'jenis_kelamin')) $table->string('jenis_kelamin')->nullable();
            if (!Schema::hasColumn('users', 'tempat_lahir')) $table->string('tempat_lahir')->nullable();
            if (!Schema::hasColumn('users', 'agama')) $table->string('agama')->nullable();
            if (!Schema::hasColumn('users', 'program_studi')) $table->string('program_studi')->nullable();
            if (!Schema::hasColumn('users', 'angkatan')) $table->string('angkatan')->nullable();
            if (!Schema::hasColumn('users', 'jenis_kelas')) $table->string('jenis_kelas')->nullable();
            if (!Schema::hasColumn('users', 'status')) $table->string('status')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nik')) $table->dropColumn('nik');
            if (Schema::hasColumn('users', 'npwp')) $table->dropColumn('npwp');
            if (Schema::hasColumn('users', 'nim')) $table->dropColumn('nim');
            if (Schema::hasColumn('users', 'jenis_kelamin')) $table->dropColumn('jenis_kelamin');
            if (Schema::hasColumn('users', 'tempat_lahir')) $table->dropColumn('tempat_lahir');
            if (Schema::hasColumn('users', 'agama')) $table->dropColumn('agama');
            if (Schema::hasColumn('users', 'program_studi')) $table->dropColumn('program_studi');
            if (Schema::hasColumn('users', 'angkatan')) $table->dropColumn('angkatan');
            if (Schema::hasColumn('users', 'jenis_kelas')) $table->dropColumn('jenis_kelas');
            if (Schema::hasColumn('users', 'status')) $table->dropColumn('status');
        });
    }
}; 