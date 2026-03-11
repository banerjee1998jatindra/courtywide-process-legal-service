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
        Schema::create('serves', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->integer('ldmax_addr_id')->nullable();
            $table->text('p_t_serve')->nullable();
            $table->string('role_type')->nullable();
            $table->string('role')->nullable();
            $table->string('agent')->nullable();
            $table->longText('address')->nullable();
            $table->text('state')->nullable();
            $table->text('zip')->nullable();
            $table->text('city')->nullable();
            $table->text('unit')->nullable();
            $table->longText('business_name')->nullable();
            $table->longText('type')->nullable();
            $table->string('timezone')->nullable();
            $table->string('h_date')->nullable();
            $table->string('dept')->nullable();
            $table->string('w_fee')->nullable();
            $table->string('proof')->nullable();
            $table->string('s_inst')->nullable();
            $table->tinyInteger('status');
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
        Schema::dropIfExists('serves');
    }
};
