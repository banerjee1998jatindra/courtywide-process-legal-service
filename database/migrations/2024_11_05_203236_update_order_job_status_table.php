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
        Schema::table('order_job_status', function (Blueprint $table) {
            // Add new columns
            $table->string('unit')->nullable()->after('zip_code');
            $table->string('address_type')->nullable()->after('unit');
            $table->string('business_name')->nullable()->after('address_type');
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
            $table->dropColumn('unit');
            $table->dropColumn('address_type');
            $table->dropColumn('business_name');
        });
    }
};
