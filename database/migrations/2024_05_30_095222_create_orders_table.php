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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('order_id')->nullable();
            $table->foreignId('ldmax_id')->nullable();
            $table->string('case_id')->nullable();
            $table->string('l_client')->nullable();
            $table->string('b_code')->nullable();
            $table->string('order_type')->nullable();
            $table->boolean('doc_check')->default(false);
            $table->boolean('add_check')->default(false);
            $table->boolean('service_check')->default(false);
            $table->string('attempt_type')->nullable();
            $table->string('attempt_time')->nullable();
            $table->string('internal_reference_number')->nullable();
            $table->string('notification')->nullable();
            $table->integer('step')->default(1);
            $table->string('status')->default('draft');
            $table->boolean('email_sent')->default(false);
            $table->bigInteger('ca_court')->nullable();
            $table->bigInteger('non_ca_court')->nullable();
            $table->longText('ca_court_address')->nullable();
            $table->longText('non_ca_court_address')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('country')->nullable();
            $table->string('plaintiff_name')->nullable();
            $table->string('defendant_name')->nullable();
            $table->string('attorney_for')->nullable();
            $table->string('package_name')->nullable();
            $table->string('county_id')->nullable();
            $table->string('docs_id')->nullable();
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
        Schema::dropIfExists('orders');
    }
};
