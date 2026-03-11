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
        Schema::create('serve_address', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->string('case_no');
            $table->string('s_no')->nullable();
            $table->string('address');
            $table->text('unit')->nullable();
            $table->text('city')->nullable();
            $table->text('state')->nullable();
            $table->text('zip')->nullable();
            $table->longText('business_name')->nullable();
            $table->longText('type')->nullable();
            $table->string('timezone')->nullable();
            $table->string('h_date')->nullable();
            $table->string('dept')->nullable();
            $table->string('w_fee')->nullable();
            $table->string('proof')->nullable();
            $table->string('s_inst')->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('serve_address');
    }
};
