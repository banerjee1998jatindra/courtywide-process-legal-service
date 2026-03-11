<?php

use App\Models\admin;
use App\Models\order;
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
        Schema::create('manner_of_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', [order::TYPE_PROCESS_SERVING, order::TYPE_SUBPOENA_FORM, order::TYPE_ERECORDING_FORM])->default(order::TYPE_PROCESS_SERVING);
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
        Schema::dropIfExists('manner_of_services');
    }
};
