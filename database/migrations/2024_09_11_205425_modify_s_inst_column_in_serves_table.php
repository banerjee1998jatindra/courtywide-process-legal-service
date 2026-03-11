<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ModifySInstColumnInServesTable extends Migration
{
    public function up()
    {
        // Modify the s_inst column to TEXT using raw SQL
        DB::statement('ALTER TABLE serves MODIFY s_inst TEXT');
    }

    public function down()
    {
        // Revert the s_inst column to VARCHAR(255) using raw SQL
        DB::statement('ALTER TABLE serves MODIFY s_inst VARCHAR(255)');
    }
}

