<?php

namespace Database\Seeders;

use App\Models\SubpoenaForm;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Call individual seeders
        $this->call([
            CourtDefinedDocumentSeeder::class,
            CourtSeeder::class,
            ERecordingCountiesSeeder::class,
            GenerateAdminSeeder::class,
            MobileCarriersTableSeeder::class,
            PaymentFrequencySeeder::class,
            PriceZoneSeeder::class,
            ProcessServerStatusSeeder::class,
            ProofTypeSeeder::class,
            SubpoenaCourtsSeeder::class,
            SubpoenaFormSeeder::class,
            ZipCodeSeeder::class,
            ZipDataSeeder::class,
            StateSeeder::class,
            CountySeeder::class,
            CitySeeder::class,
            ZipSeeder::class
        ]);
    }
}