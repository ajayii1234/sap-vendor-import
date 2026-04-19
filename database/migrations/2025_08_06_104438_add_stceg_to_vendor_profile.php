<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vendor_profile', function (Blueprint $table) {
            // adjust length if you know the max; otherwise default to 255
            $table->string('STCEG')->nullable()->after('STENR');
        });
    }

    public function down()
    {
        Schema::table('vendor_profile', function (Blueprint $table) {
            $table->dropColumn('STCEG');
        });
    }
};
