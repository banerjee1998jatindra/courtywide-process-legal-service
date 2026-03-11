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
            $table->unsignedBigInteger('vendor_id')->nullable()->after('email');
            $table->string('password')->after('vendor_id');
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
            $table->dropColumn('vendor_id');
            $table->dropColumn('password');
        });
    }
};
