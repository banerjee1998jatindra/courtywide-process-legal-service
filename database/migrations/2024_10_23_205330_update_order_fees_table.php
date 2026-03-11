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
        Schema::table('order_fees', function (Blueprint $table) {
            // Add new columns
            $table->enum('type', [OrderFee::TYPE_SERVICE, OrderFee::TYPE_STATUTORY])->default(OrderFee::TYPE_SERVICE)   // Set default value
            ->after('job_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_fees', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('type');
        });
    }
};
