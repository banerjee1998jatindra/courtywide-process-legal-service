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
        Schema::table('admins', function (Blueprint $table) {
            // Change the column type to ENUM
            DB::statement("ALTER TABLE `admins` MODIFY `role` ENUM('super_admin', 'staff_admin', 'owner_admin', 'staff') NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the `role` column back to VARCHAR
        Schema::table('admins', function (Blueprint $table) {
            // Change the column type back to VARCHAR
            DB::statement("ALTER TABLE `admins` MODIFY `role` VARCHAR(255) NOT NULL");
        });
    }
};
