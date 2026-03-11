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
        DB::statement("
            ALTER TABLE admins 
            MODIFY role ENUM(
                'super_admin', 
                'staff_admin', 
                'owner_admin', 
                'staff', 
                'attorney_admin', 
                'attorney_staff_member', 
                'staff_member'
            ) NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            ALTER TABLE admins 
            MODIFY role ENUM(
                'super_admin', 
                'staff_admin', 
                'owner_admin', 
                'staff'
            ) NOT NULL
        ");
    }
};
