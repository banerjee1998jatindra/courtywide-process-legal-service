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
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('case_no')->nullable();
            $table->string('type')->nullable();
            $table->string('role')->nullable();
            $table->string('role_type')->nullable();
            $table->text('name')->nullable();
            $table->string('sfx')->nullable();
            $table->string('l_client')->nullable();
            $table->string('temp_l_client')->nullable();
            $table->string('b_code')->nullable();
            $table->string('temp_b_code')->nullable();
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
        Schema::dropIfExists('parties');
    }
};
