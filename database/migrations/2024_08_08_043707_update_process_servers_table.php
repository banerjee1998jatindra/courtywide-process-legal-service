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
        Schema::table('process_servers', function (Blueprint $table) {
            $table->string('driver_license_image')->nullable()->after('mobile_carrier');
            $table->string('coverage_area_fees_details')->nullable()->after('driver_license_image');
            $table->string('process_server_license_image')->nullable()->after('coverage_area_fees_details');
            $table->string('copy_of_bond')->nullable()->after('process_server_license_image');
            $table->string('corporate_filing_documents')->nullable()->after('copy_of_bond');
            $table->string('w9')->nullable()->after('corporate_filing_documents');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_servers', function (Blueprint $table) {
            $table->dropColumn('driver_license_image');
            $table->dropColumn('coverage_area_fees_details');
            $table->dropColumn('process_server_license_image');
            $table->dropColumn('copy_of_bond');
            $table->dropColumn('corporate_filing_documents');
            $table->dropColumn('w9');
        });
    }
};
