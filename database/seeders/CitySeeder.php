<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\County;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        City::truncate();
        $csvFilePath = storage_path('csv/serving_zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            foreach ($csv as $record) {
                $countyName = $record['County'];
                $stateName = $record['StateFullName'];
                $city = $record['City'];
                $city_alias_name = $record['CityAliasName'];

                $state = State::where('name', $stateName)->first();
                $county = County::where('name', $countyName)->first();

                if ($state && $county) {
                    // Insert into the database
                    DB::table('cities')->insert([
                        'state_id' => $state->id,
                        'county_id' => $county->id,
                        'name' => $city,
                        'alias_name' => $city_alias_name,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
