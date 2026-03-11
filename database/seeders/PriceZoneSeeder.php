<?php

namespace Database\Seeders;

use App\Models\PriceZone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class PriceZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PriceZone::truncate();
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/price_zones.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $record) {
                // Insert into the database
                DB::table('price_zones')->insert([
                    'zip_code' => $record['ZipCode'],
                    'city' => $record['City'],
                    'state' => $record['State'],
                    'county' => $record['County'],
                    'city_alias' => $record['City Alias Name'],
                    'pricing_zone' => $record['PricingZone'],
                    'routine' => $record['Routine'],
                    'priority' => $record['Priority'],
                    'urgent' => $record['Ugent'],
                    'on_demand' => $record['On-Demand'],
                    'affiliate_name' => $record['Affiliate/Agent/Contractor Name'],
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
