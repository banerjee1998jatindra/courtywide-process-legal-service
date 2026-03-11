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
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->unsignedBigInteger('server_id')->nullable()->after('attempt_time');
            $table->string('work_order')->nullable()->after('server_id');
            $table->text('service_copy')->nullable()->after('work_order');
            $table->enum('status', ['incoming', 'pending', 'executed', 'completed'])->default('incoming')->after('service_copy');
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
            $table->dropColumn('server_id');
            $table->dropColumn('work_order');
            $table->dropColumn('service_copy');
            $table->dropColumn('status');
        });
    }
};
