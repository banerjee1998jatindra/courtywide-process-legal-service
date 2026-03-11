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
            $table->string('paid_by')->nullable()->after('type');
            $table->string('for')->nullable()->after('paid_by');
            $table->string('to')->nullable()->after('for');
            $table->string('check')->nullable()->after('to');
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
            $table->dropColumn('paid_by');
            $table->dropColumn('for');
            $table->dropColumn('to');
            $table->dropColumn('check');
        });
    }
};
