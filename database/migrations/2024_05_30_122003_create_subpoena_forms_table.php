<?php

use App\Models\SubpoenaForm;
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
        Schema::create('subpoena_forms', function (Blueprint $table) {
            $table->id();
            $table->string('form_name')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', [SubpoenaForm::STATUS_ACTIVE, SubpoenaForm::STATUS_INACTIVE])->default(SubpoenaForm::STATUS_ACTIVE);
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
        Schema::dropIfExists('subpoena_forms');
    }
};
