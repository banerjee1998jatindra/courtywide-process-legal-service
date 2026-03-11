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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->integer('owner_id')->nullable();
            $table->string('ldmax_id')->nullable();
            $table->string('quickbooks_customer_id')->nullable();
            $table->boolean('open_credit')->default(0)->comment('0 = not open, 1= open credit');
            $table->boolean('open_credit_verify')->default(0);
            $table->string('organization_name', 250)->nullable();
            $table->boolean('attorney')->default(0);
            $table->string('role', 100)->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->boolean('verified')->default(0);
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->string('email_verify_code', 100)->nullable();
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
        Schema::dropIfExists('admins');
    }
};
