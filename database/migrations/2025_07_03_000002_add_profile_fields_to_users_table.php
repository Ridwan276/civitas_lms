<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // $table->string('nik')->nullable();
            // $table->string('npwp')->nullable();
            // $table->string('nim')->nullable();
            // $table->string('jenis_kelamin')->nullable();
            // $table->string('tempat_lahir')->nullable();
            // $table->string('agama')->nullable();
            // $table->string('program_studi')->nullable();
            // $table->string('angkatan')->nullable();
            // $table->string('jenis_kelas')->nullable();
            // $table->string('status')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'npwp',
                'nim',
                'jenis_kelamin',
                'tempat_lahir',
                'agama',
                'program_studi',
                'angkatan',
                'jenis_kelas',
                'status',
            ]);
        });
    }
}; 