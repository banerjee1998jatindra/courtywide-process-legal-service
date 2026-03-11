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
        Schema::table('admin_info', function (Blueprint $table) {
            // Add new columns
            $table->string('billing_zip')->nullable()->after('billing_city');
            $table->string('city')->nullable()->after('billing_zip');
            $table->string('state')->nullable()->after('city');
            $table->string('job_title')->nullable()->after('office_id');
            $table->boolean('auto_assign_orders')->nullable()->after('notes');
            $table->string('process_reg')->nullable()->after('auto_assign_orders');
            $table->string('reg_state')->nullable()->after('process_reg');
            $table->string('expiration_date')->nullable()->after('reg_state');
            $table->string('skype_id')->nullable()->after('expiration_date');
            $table->string('signature_image')->nullable()->after('skype_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admin_info', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn('billing_zip');
            $table->dropColumn('city');
            $table->dropColumn('state');
            $table->dropColumn('job_title');
            $table->dropColumn('auto_assign_orders');
            $table->dropColumn('process_reg');
            $table->dropColumn('reg_state');
            $table->dropColumn('expiration_date');
            $table->dropColumn('skype_id');
            $table->dropColumn('signature_image');
        });
    }
};
