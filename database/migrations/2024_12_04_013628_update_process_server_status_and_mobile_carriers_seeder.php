<?php

use App\Models\MobileCarrier;
use App\Models\ProcessServerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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
        // Call the seeders with the --force flag
        Artisan::call('db:seed', [
            '--class' => 'ProcessServerStatusSeeder',
            '--force' => true
        ]);

        Artisan::call('db:seed', [
            '--class' => 'MobileCarriersTableSeeder',
            '--force' => true
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Empty the tables seeded by the above seeders
        ProcessServerStatus::truncate();
        MobileCarrier::truncate();
    }
};
