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
        Schema::create('order_job_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_job_status_id');
            $table->string('keys');
            $table->text('value');
            $table->timestamps();

            // Foreign key constraint (assuming you have an orders table)
            $table->foreign('order_job_status_id')->references('id')->on('order_job_status')->onDelete('cascade');

            // Unique constraint for the combination of order_job_status_id and keys
            $table->unique(['order_job_status_id', 'keys']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_job_settings');
    }
};
