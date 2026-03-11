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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->integer('servee_id')->nullable();
            $table->string('case_no')->nullable();
            $table->string('type', 100)->nullable();
            $table->string('s_no')->nullable();
            $table->string('d_t_u')->nullable();
            $table->string('d_title')->nullable();
            $table->string('document')->nullable();
            $table->string('s_d')->nullable();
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
        Schema::dropIfExists('documents');
    }
};
