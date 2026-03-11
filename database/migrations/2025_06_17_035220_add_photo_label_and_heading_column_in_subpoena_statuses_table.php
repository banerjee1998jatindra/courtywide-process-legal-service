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
        Schema::table('subpoena_statuses', function (Blueprint $table) {
            $table->string('additional_service_information_model_heading')->nullable()->after('additional_service_information_modal');
            $table->string('photo_label')->nullable()->after('photo_required');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subpoena_statuses', function (Blueprint $table) {
            $table->dropColumn('additional_service_information_model_heading');
            $table->dropColumn('photo_label');
        });
    }
};
