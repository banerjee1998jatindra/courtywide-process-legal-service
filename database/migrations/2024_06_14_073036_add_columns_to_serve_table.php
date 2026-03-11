<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToServeTable extends Migration
{
    public function up()
    {
        Schema::table('serves', function (Blueprint $table) {
            $table->string('amount')->nullable()->after('agent');
            $table->string('attempt_type')->nullable()->after('amount');
        });
    }

    public function down()
    {
        Schema::table('serve', function (Blueprint $table) {
            $table->dropColumn('amount');
            $table->dropColumn('attempt_type');
        });
    }
}
