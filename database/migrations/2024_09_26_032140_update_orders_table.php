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
        Schema::table('orders', function (Blueprint $table) {
            // Add new columns
            $table->string('applicant_name')->after('defendant_name');
            // Add new columns
            $table->string('other_applicant_type')->nullable()->after('attorney_for');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('applicant_name');
            // Drop the newly added columns
            $table->dropColumn('other_applicant_type');
        });
    }
};
