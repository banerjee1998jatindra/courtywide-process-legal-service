<?php

use App\Models\OrderFee;
use Illuminate\Database\Migrations\Migration;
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
        // Modify the 'type' enum column to include the new constant TYPE_VENDOR
        DB::statement("
            ALTER TABLE `order_fees`
            MODIFY COLUMN `type` ENUM('" . OrderFee::TYPE_SERVICE . "', '" . OrderFee::TYPE_STATUTORY . "', '" . OrderFee::TYPE_VENDOR . "')
            DEFAULT '" . OrderFee::TYPE_SERVICE . "'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Rollback to the previous 'type' enum values without TYPE_VENDOR
        DB::statement("
            ALTER TABLE `order_fees`
            MODIFY COLUMN `type` ENUM('" . OrderFee::TYPE_SERVICE . "', '" . OrderFee::TYPE_STATUTORY . "')
            DEFAULT '" . OrderFee::TYPE_SERVICE . "'
        ");
    }
};
