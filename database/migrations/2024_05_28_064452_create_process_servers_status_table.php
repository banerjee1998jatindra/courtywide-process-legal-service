<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessServersStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_servers_status', function (Blueprint $table) {
            $table->id(); // This will create an auto-incrementing primary key
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('type');
            $table->boolean('required')->default(0);
            $table->string('additional_info_placeholder');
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
        Schema::dropIfExists('process_servers_status');
    }
}
