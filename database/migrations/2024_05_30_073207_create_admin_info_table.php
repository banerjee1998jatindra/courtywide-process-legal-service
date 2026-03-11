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
        Schema::create('admin_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('admin_id');
            $table->string('type_of_account', 100)->nullable();
            $table->string('account_name')->nullable();
            $table->string('address')->nullable();
            $table->string('billing_name')->nullable();
            $table->string('billing_email')->nullable();
            $table->string('billing_phone')->nullable();
            $table->string('billing_state')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('zip')->nullable();
            $table->string('billing_code_on_invoice', 11)->default('0');
            $table->string('payment_token')->nullable();
            $table->string('stax_customer_id')->nullable();
            $table->unsignedTinyInteger('payment_type')->default(1)->comment('1 = credit, 2 = ach, 3 = open credit');
            $table->string('referral', 100)->nullable();
            $table->string('referral_other')->nullable();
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
        Schema::dropIfExists('admin_info');
    }
};
