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
        Schema::table('process_servers', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('signature')->comment('0 = Inactive, 1= Active');
            $table->text('street_address_2')->after('street_address_1')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_servers', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('street_address_2');
        });
    }
};
