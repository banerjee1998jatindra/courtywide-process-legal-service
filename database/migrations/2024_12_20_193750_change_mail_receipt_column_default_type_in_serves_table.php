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
        Schema::table('serves', function (Blueprint $table) {
            DB::statement('ALTER TABLE serves MODIFY mail_receipt VARCHAR(255) DEFAULT NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('serves', function (Blueprint $table) {
            DB::statement('ALTER TABLE serves ALTER COLUMN mail_receipt DROP DEFAULT');
        });
    }
};
