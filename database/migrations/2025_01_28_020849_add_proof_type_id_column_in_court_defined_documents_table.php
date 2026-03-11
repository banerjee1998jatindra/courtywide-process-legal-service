<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('court_defined_documents', function (Blueprint $table) {
            DB::statement("ALTER TABLE `court_defined_documents` ADD `proof_type_id` VARCHAR(255) NULL AFTER `document`");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('court_defined_documents', function (Blueprint $table) {
            DB::statement("ALTER TABLE `court_defined_documents` DROP COLUMN `proof_type_id`");
        });
    }
};
