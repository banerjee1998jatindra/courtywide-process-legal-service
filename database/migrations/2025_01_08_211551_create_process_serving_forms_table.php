<?php

use App\Models\ProcessServingForm;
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
        Schema::create('process_serving_forms', function (Blueprint $table) {
            $table->id();
            $table->string('form_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('proof_type_id')->nullable();
            $table->string('parent_id')->nullable();
            $table->enum('main', [0, 1])->default(1);
            $table->enum('status', [0, 1])->default(1);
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
        Schema::dropIfExists('process_serving_forms');
    }
};
