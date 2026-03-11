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
        Schema::create('order_attorney_address', function (Blueprint $table) {
            $table->id();
            $table->string('order_job_status_id');
            $table->string('attorney_id');
            $table->longText('address')->nullable();
            $table->text('state')->nullable();
            $table->text('zip')->nullable();
            $table->text('city')->nullable();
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
        Schema::dropIfExists('order_attorney_address');
    }
};
