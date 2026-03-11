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
            $table->bigInteger('x_axis')->nullable()->after('execution_type');
            $table->bigInteger('y_axis')->nullable()->after('x_axis');
            $table->bigInteger('signature_height')->nullable()->after('y_axis');
            $table->bigInteger('signature_width')->nullable()->after('signature_height');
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
            $table->dropColumn(['signature_width', 'signature_height', 'y_axis', 'x_axis']);
        });
    }
};
