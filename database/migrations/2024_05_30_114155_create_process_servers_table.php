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
        Schema::create('process_servers', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['vendor', 'affiliate'])->default('vendor');
            $table->string('name')->nullable();
            $table->string('attention', 2555)->nullable();
            $table->text('street_address_1')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 100)->nullable();
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('process_servers');
    }
};
