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
        Schema::table('document_records', function (Blueprint $table) {
            // Add new columns
            $table->string('e_record_id')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('document_records', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('e_record_id');
        });
    }
};
