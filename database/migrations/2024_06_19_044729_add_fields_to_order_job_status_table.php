<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOrderJobStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_job_status', function (Blueprint $table) {
            $table->string('state')->nullable()->after('servee_info');
            $table->string('city')->nullable()->after('state');
            $table->string('zip_code')->nullable()->after('city');
            $table->string('hearing_date')->nullable()->after('zip_code');
            $table->string('hearing_time')->nullable()->after('hearing_date');
            $table->text('instructions')->nullable()->after('hearing_time');
            $table->text('notes')->nullable()->after('instructions');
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
            $table->dropColumn(['state', 'city', 'zip_code', 'hearing_date', 'hearing_time', 'instructions']);
        });
    }
}
