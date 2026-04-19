<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorProfileTable extends Migration
{
    public function up()
    {
        Schema::create('vendor_profile', function (Blueprint $table) {
            $table->string('LIFNR', 20)->primary();   // vendor ID
            $table->string('NAME1')->nullable();
            $table->string('NAME2')->nullable();
            $table->string('ADRNR', 20)->nullable();
            $table->string('STENR')->nullable();
            $table->string('STREET')->nullable();
            $table->string('HOUSE_NUM1')->nullable();
            $table->string('CITY1')->nullable();
            $table->char('COUNTRY', 5)->nullable();
            $table->string('REGION')->nullable();
            $table->string('TEL_NUMBER')->nullable();
            $table->string('EMAIL')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendor_profile');
    }
}
