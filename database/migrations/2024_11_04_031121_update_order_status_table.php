<?php

use App\Models\OrderFee;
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
        Schema::table('order_status', function (Blueprint $table) {
            // Add new columns
            $table->string('status_by')->nullable()->after('time');
            $table->string('status_by_type')->nullable()->after('status_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_status', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('status_by');
            $table->dropColumn('status_by_type');
        });
    }
};
