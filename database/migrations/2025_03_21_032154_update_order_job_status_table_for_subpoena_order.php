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
            $table->string('court_dispatch_vendor_id')->nullable()->after('server_id');
            $table->string('court_dispatch_vendor_role')->nullable()->after('court_dispatch_vendor_id');
            $table->string('court_dispatch_server_id')->nullable()->after('court_dispatch_vendor_role');
            $table->string('court_dispatch_server_role')->nullable()->after('court_dispatch_server_id');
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
            $table->dropColumn('court_dispatch_vendor_id');
            $table->dropColumn('court_dispatch_vendor_role');
            $table->dropColumn('court_dispatch_server_id');
            $table->dropColumn('court_dispatch_server_role');
        });
    }
};
