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
        Schema::table('order_attorney_address', function (Blueprint $table) {
            // Add new columns
            $table->string('name')->nullable()->after('attorney_id');
            // Add new columns
            $table->string('b_id')->nullable()->after('name');
            // Add new columns
            $table->string('firm_name')->nullable()->after('b_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_attorney_address', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('name');
            // Drop the newly added columns
            $table->dropColumn('b_id');
            // Drop the newly added columns
            $table->dropColumn('firm_name');
        });
    }
};
