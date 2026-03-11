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
        Schema::create('zip_datas', function (Blueprint $table) {
            $table->id();
            $table->string('zipcode')->nullable();
            $table->string('city')->nullable();
            $table->string('county')->nullable();
            $table->string('ca')->nullable();
            $table->string('notices')->nullable();
            $table->string('complaints')->nullable();
            $table->string('notice')->nullable();
            $table->string('notice_rush')->nullable();
            $table->string('complaint')->nullable();
            $table->string('complaint_rush')->nullable();
            $table->string('notice_email')->nullable();
            $table->string('complaint_email')->nullable();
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
        Schema::dropIfExists('zip_datas');
    }
};
