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
            // Add new columns
            $table->decimal('submission_fee', 8, 2)->default(0.00)->after('fees_charges');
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
            // Drop the newly added columns
            $table->dropColumn('submission_fee');
        });
    }
};
