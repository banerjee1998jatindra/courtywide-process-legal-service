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
        Schema::table('process_serving_forms', function (Blueprint $table) {
            $table->string('mail_receipt')->nullable()->after('signature_width');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_serving_forms', function (Blueprint $table) {
            $table->dropColumn('mail_receipt');
        });
    }
};
