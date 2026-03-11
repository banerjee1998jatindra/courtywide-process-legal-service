<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateOrderJobsStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_job_status', function (Blueprint $table) {
            // Add the new post_batch_id column
            $table->unsignedBigInteger('post_batch_id')->nullable()->after('batch_id');

            // Add the new pay_batch_id column
            $table->unsignedBigInteger('pay_batch_id')->nullable()->after('post_batch_id');
        });

        // Copy data from batch_id to post_batch_id
        DB::statement('UPDATE order_job_status SET post_batch_id = batch_id');

        // Drop the old batch_id column
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->dropColumn('batch_id');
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
            // Add the old batch_id column back
            $table->unsignedBigInteger('batch_id')->nullable()->after('pay_batch_id');
        });

        // Copy data from post_batch_id to batch_id
        DB::statement('UPDATE order_job_status SET batch_id = post_batch_id');

        // Drop the post_batch_id and pay_batch_id columns
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->dropColumn(['post_batch_id', 'pay_batch_id']);
        });
    }
}
