<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // if (!Schema::hasColumn('users', 'tempat_lahir')) {
            //     $table->string('tempat_lahir')->nullable();
            // }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tempat_lahir')) {
                $table->dropColumn('tempat_lahir');
            }
        });
    }
}; 