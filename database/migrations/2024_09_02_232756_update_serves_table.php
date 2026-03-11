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
        Schema::table('serves', function (Blueprint $table) {

            // Add new columns
            $table->string('attempt_date')->nullable()->after('attempt_type');
            $table->string('attempt_time')->nullable()->after('attempt_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('serves', function (Blueprint $table) {

            // Drop the newly added columns
            $table->dropColumn('attempt_date');
            $table->dropColumn('attempt_time');
        });
    }
};
