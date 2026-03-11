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
        Schema::create('e_recording_counties', function (Blueprint $table) {
            $table->id();
            $table->string('name', 250)->nullable();
            $table->string('recipientID', 250)->nullable();
            $table->string('state', 250)->nullable();
            $table->text('link')->nullable();
            $table->string('document_type', 200)->nullable();
            $table->integer('status');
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
        Schema::dropIfExists('e_recording_counties');
    }
};
