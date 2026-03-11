<?php

namespace Database\Seeders;

use App\Models\ServingCity;
use App\Models\ServingCounty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ServingZipCodeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $csvFilePath = storage_path('csv/serving_zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            foreach ($csv as $record) {
                $zipCode = $record['zip_code'];
                $cityName = $record['city'];
                $countyName = $record['county'];

                $city = ServingCity::where('name', $cityName)->first();
                $county = ServingCounty::where('name', $countyName)->first();

                if ($city && $county) {
                    // Insert into the database
                    DB::table('serving_zip_code')->insert([
                        'zip_code' => $zipCode,
                        'city_id' => $city->id,
                        'county_id' => $county->id,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
