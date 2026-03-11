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
        Schema::create('attornies', function (Blueprint $table) {
            $table->id();
            $table->integer('admin_id');
            $table->integer('owner_id')->nullable();
            $table->integer('ldmax_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('firm_name')->nullable();
            $table->string('street_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('zip', 100)->nullable();
            $table->string('city_state_zip')->nullable();
            $table->string('b_id')->nullable();
            $table->string('password')->nullable();
            $table->string('temp_password')->nullable();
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
        Schema::dropIfExists('attornies');
    }
};
