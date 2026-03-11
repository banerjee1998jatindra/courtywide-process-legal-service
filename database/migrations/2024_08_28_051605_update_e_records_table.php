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
        Schema::table('e_records', function (Blueprint $table) {
            // Remove existing columns
            $table->dropColumn('package_name');
            $table->dropColumn('county_id');

            // Add new columns
            $table->string('doc_file')->nullable()->after('doc_id');
            $table->string('doc_name')->nullable()->after('doc_file');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('e_records', function (Blueprint $table) {
            // Add the removed columns back
            $table->string('package_name')->nullable();
            $table->string('county_id')->nullable();

            // Drop the newly added columns
            $table->dropColumn('doc_file');
            $table->dropColumn('doc_name');
        });
    }
};
