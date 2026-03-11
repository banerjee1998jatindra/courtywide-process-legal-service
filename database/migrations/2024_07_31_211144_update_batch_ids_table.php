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
        Schema::table('batch_ids', function (Blueprint $table) {
            // Add the new statement_batch_id column
            $table->unsignedBigInteger('statement_batch_id')->nullable()->after('pay_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('batch_ids', function (Blueprint $table) {
            // Drop the statement_batch_id column
            $table->dropColumn('statement_batch_id');
        });
    }
};
