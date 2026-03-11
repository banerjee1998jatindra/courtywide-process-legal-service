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
            $table->string('status')->nullable()->after('recorded_document');
            $table->string('reason')->nullable()->after('status');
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
            $table->dropColumn('status');
            $table->dropColumn('reason');
        });
    }
};
