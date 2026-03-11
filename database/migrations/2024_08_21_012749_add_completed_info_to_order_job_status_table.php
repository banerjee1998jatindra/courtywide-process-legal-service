<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompletedInfoToOrderJobStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->text('completed_info')->nullable()->after('servee_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->dropColumn('completed_info');
        });
    }
}
