<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->date('next_vaccination_date')->nullable()->after('vaccination_date');
        });
    }

    public function down()
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropColumn('next_vaccination_date');
        });
    }
};