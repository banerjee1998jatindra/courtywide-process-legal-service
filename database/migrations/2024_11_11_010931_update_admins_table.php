<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::table('admins', function (Blueprint $table) {
            DB::statement("ALTER TABLE admins 
                MODIFY COLUMN account_status VARCHAR(255) COMMENT '0 = inactive, 1 = active' AFTER email_verify_code");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Move `status` and `signature` columns back to their original order
        DB::statement("ALTER TABLE admins
            MODIFY COLUMN account_status VARCHAR(255) COMMENT '0 = inactive, 1 = active' AFTER email_verify_code");
    }
};
