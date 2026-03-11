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
        Schema::create('zip_prices', function (Blueprint $table) {
            $table->id();
            $table->string('zip_code')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('county')->nullable();
            $table->string('city_alias_name')->nullable();
            $table->string('pricing_zone')->nullable();
            $table->string('routine')->nullable();
            $table->string('priority')->nullable();
            $table->string('ugent')->nullable();
            $table->string('on_demand')->nullable();
            $table->string('affiliate_name')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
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
        Schema::dropIfExists('zip_prices');
    }
};
