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
            $table->string('registered_as')->nullable()->after('role');
            $table->string('service_type')->nullable()->after('mobile_carrier');
            $table->string('driving_license_number')->nullable()->after('service_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Optionally reverse the change if necessary
        Schema::table('process_servers', function (Blueprint $table) {
            $table->dropColumn('registered_as');
            $table->dropColumn('service_type');
            $table->dropColumn('driving_license_number');
        });
    }
};
