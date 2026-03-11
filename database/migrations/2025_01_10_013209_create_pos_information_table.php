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
        Schema::create('pos_informations', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('order_job_status_id')->nullable();
            $table->text('address')->nullable();
            $table->string('user_id')->nullable();
            $table->string('proof_type_id')->nullable();
            $table->string('capacity_id')->nullable();
            $table->string('manner_of_service_id')->nullable();
            $table->string('jurisdiction')->nullable();
            $table->string('address_type')->nullable();
            $table->string('pos_form_id')->nullable();
            $table->string('document_id')->nullable();
            $table->integer('order')->default(0);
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
        Schema::dropIfExists('pos_informations');
    }
};
