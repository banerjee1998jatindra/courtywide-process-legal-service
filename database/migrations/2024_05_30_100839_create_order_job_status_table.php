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
        Schema::create('order_job_status', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('job_id')->nullable();
            $table->string('ldmax_id')->nullable();
            $table->string('invoice_id')->nullable();
            $table->text('job_details')->nullable();
            $table->tinyInteger('posted')->default(0);
            $table->tinyInteger('charged')->default(0);
            $table->tinyInteger('failed')->default(0);
            $table->text('amount')->nullable();
            $table->text('payment_details')->nullable();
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
        Schema::dropIfExists('order_job_status');
    }
};
