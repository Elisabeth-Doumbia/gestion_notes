<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('eleves', function (Blueprint $table) {
            $table->string('telephone')->nullable()->after('email');
            $table->string('numero_urgence')->nullable()->after('telephone');
        });
    }

    public function down()
    {
        Schema::table('eleves', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'numero_urgence']);
        });
    }
};
