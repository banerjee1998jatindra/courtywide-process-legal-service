<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('job_number');
            $table->date('date');
            $table->time('time');
            $table->unsignedBigInteger('status_id');
            $table->unsignedBigInteger('child_status_id');
            $table->json('related_orders')->nullable();
            $table->string('additional_info');
            $table->boolean('field_attempt')->default(false);
            $table->boolean('internal')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();

            // Adding indexes and foreign key constraints if needed
            $table->index('order_id');
            $table->index('status_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_status');
    }
}
