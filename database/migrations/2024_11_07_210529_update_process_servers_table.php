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
        Schema::table('process_servers', function (Blueprint $table) {
            DB::statement("ALTER TABLE process_servers 
                MODIFY COLUMN signature VARCHAR(255) AFTER sign_type,
                MODIFY COLUMN status VARCHAR(255) COMMENT '0 = inactive, 1 = active' AFTER signature");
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
        DB::statement("ALTER TABLE process_servers         
            MODIFY COLUMN signature VARCHAR(255) AFTER created_at,
            MODIFY COLUMN status VARCHAR(255) COMMENT '0 = inactive, 1 = active' AFTER signature");
    }
};
