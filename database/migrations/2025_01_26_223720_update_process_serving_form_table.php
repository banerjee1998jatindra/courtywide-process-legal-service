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
        Schema::table('process_serving_forms', function (Blueprint $table) {
            // Add new column
            $table->bigInteger('x_axis_page_2')->nullable()->after('y_axis');
            $table->bigInteger('y_axis_page_2')->nullable()->after('x_axis_page_2');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_serving_forms', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('x_axis_page_2');
            $table->dropColumn('y_axis_page_2');
        });
    }
};
