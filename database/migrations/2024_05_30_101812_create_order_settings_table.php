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
        Schema::create('order_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('servee_id')->nullable();
            $table->string('keys')->nullable();
            $table->longText('value')->nullable();
            $table->string('words_size')->nullable();
            $table->string('deposition_officer')->nullable();
            $table->string('deposition_date')->nullable();
            $table->string('deposition_time')->nullable();
            $table->string('deposition_address')->nullable();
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
        Schema::dropIfExists('order_settings');
    }
};
