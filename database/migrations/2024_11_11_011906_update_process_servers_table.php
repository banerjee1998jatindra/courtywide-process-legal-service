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
            $table->boolean('field_agent')->default(0)->after('signature')->comment('0 = No, 1= Yes');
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
            $table->dropColumn('field_agent');
        });
    }
};
