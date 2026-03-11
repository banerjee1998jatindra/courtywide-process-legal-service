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
            // Add new columns
            $table->string('filing_attempt_type')->nullable()->after('attempt_time');
            // Add new columns
            $table->string('filing_attempt_date')->nullable()->after('filing_attempt_type');
            // Add new columns
            $table->string('filing_attempt_time')->nullable()->after('filing_attempt_date');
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
            // Drop the newly added columns
            $table->dropColumn('filing_attempt_type');
            // Drop the newly added columns
            $table->dropColumn('filing_attempt_date');
            // Drop the newly added columns
            $table->dropColumn('filing_attempt_time');
        });
    }
};
