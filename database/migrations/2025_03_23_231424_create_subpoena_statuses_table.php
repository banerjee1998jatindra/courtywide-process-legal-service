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
        Schema::create('subpoena_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('type');
            $table->string('execution_type')->nullable();
            $table->boolean('required')->default(0);
            $table->enum('role', ['server', 'admin'])->nullable();
            $table->string('additional_info_placeholder')->nullable();
            $table->enum('additional_service_information_modal', ['show', 'hide'])->default('hide');
            $table->boolean('mailed_date_show')->default(false);
            $table->boolean('mailed_date_required')->default(false);
            $table->boolean('mailed_from_city_show')->default(false);
            $table->boolean('mailed_from_city_required')->default(false);
            $table->boolean('title_relationship_show')->default(false);
            $table->boolean('title_relationship_required')->default(false);
            $table->boolean('servee_personal_info_show')->default(false);
            $table->boolean('servee_personal_info_required')->default(false);
            $table->boolean('description_show')->default(false);
            $table->string('description_title')->nullable();
            $table->boolean('description_required')->default(false);
            $table->boolean('photo_required')->default(false);
            $table->boolean('skip_button_show')->default(false);
            $table->string('dispatch_type')->nullable();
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
        Schema::dropIfExists('subpoena_statuses');
    }
};
