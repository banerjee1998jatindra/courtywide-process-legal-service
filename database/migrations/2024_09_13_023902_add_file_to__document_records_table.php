<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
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
        DB::statement("
            ALTER TABLE `document_records`
            ADD COLUMN `county_id` VARCHAR(255) NULL AFTER `e_record_id`;
        ");

        DB::statement("
            ALTER TABLE `document_records`
            ADD COLUMN `document` VARCHAR(255) NULL AFTER `e_record_id`;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Use DB::statement to reverse the changes
        DB::statement("
            ALTER TABLE `document_records`
            DROP COLUMN `county_id`, `document`;
        ");
    }
};
