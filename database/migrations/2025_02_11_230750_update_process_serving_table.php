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
            // Add new column
            $table->bigInteger('photo_attachment_x_axis')->nullable()->after('signature_width');
            $table->bigInteger('photo_attachment_y_axis')->nullable()->after('photo_attachment_x_axis');
            $table->bigInteger('photo_attachment_height')->nullable()->after('photo_attachment_y_axis');
            $table->bigInteger('photo_attachment_width')->nullable()->after('photo_attachment_height');
            $table->enum('photo_attachment', [0, 1])->default(0)->after('photo_attachment_width');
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
            // Drop the newly added columns
            $table->dropColumn('photo_attachment_x_axis');
            $table->dropColumn('photo_attachment_y_axis');
            $table->dropColumn('photo_attachment_height');
            $table->dropColumn('photo_attachment_width');
            $table->dropColumn('photo_attachment');
        });
    }
};
