<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('court_name')->nullable();
            $table->string('jurisdiction')->nullable();
            $table->string('address')->nullable();
            $table->string('city_name')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('county_name')->nullable();
            $table->string('court_level')->nullable();
            $table->string('court_type')->nullable();
            $table->string('affiliate')->nullable();
            $table->string('active_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('courts');
    }
};
