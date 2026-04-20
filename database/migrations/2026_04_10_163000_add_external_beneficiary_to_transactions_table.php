<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // On ajoute seulement external_beneficiary (beneficiary_id existe déjà)
            $table->string('external_beneficiary')->nullable()->after('beneficiary_id');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('external_beneficiary');
        });
    }
};
