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
            $table->string('primary_contact_name')->nullable()->after('address');
            // Add new columns
            $table->string('primary_contact_email')->nullable()->after('primary_contact_name');
            // Add new columns
            $table->string('primary_contact_phone_number')->nullable()->after('primary_contact_email');
            // Add new columns
            $table->string('secondary_contact_name')->nullable()->after('primary_contact_phone_number');
            // Add new columns
            $table->string('secondary_contact_email')->nullable()->after('secondary_contact_name');
            // Add new columns
            $table->string('secondary_contact_phone_number')->nullable()->after('secondary_contact_email');
            // Add new columns
            $table->text('notes')->nullable()->after('secondary_contact_phone_number');
            // Add new columns
            $table->string('payment_status')->nullable()->after('notes');
            // Add new columns
            $table->string('payment_frequency')->nullable()->after('payment_status');
            // Add new columns
            $table->string('pre_auth')->nullable()->after('payment_frequency');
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
            $table->dropColumn('primary_contact_name');
            // Drop the newly added columns
            $table->dropColumn('primary_contact_email');
            // Drop the newly added columns
            $table->dropColumn('primary_contact_phone_number');
            // Drop the newly added columns
            $table->dropColumn('secondary_contact_name');
            // Drop the newly added columns
            $table->dropColumn('secondary_contact_email');
            // Drop the newly added columns
            $table->dropColumn('secondary_contact_phone_number');
            // Drop the newly added columns
            $table->dropColumn('notes');
            // Drop the newly added columns
            $table->dropColumn('payment_status');
            // Drop the newly added columns
            $table->dropColumn('payment_frequency');
            // Drop the newly added columns
            $table->dropColumn('pre_auth');
        });
    }
};
