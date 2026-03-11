<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\County;
use App\Models\State;
use App\Models\Zip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ZipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Zip::truncate();
        $csvFilePath = storage_path('csv/serving_zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            $zips = [];

            foreach ($csv as $record) {
                $countyName = $record['County'];
                $stateName = $record['StateFullName'];
                $cityName = $record['City'];
                $cityAliasName = $record['CityAliasName'];
                $zipCode = $record['ZipCode'];

                $state = State::where('name', $stateName)->first();
                $county = County::where('name', $countyName)->first();
                $city = City::where('state_id', $state->id)->where('county_id', $county->id)->where('name', $cityName)->where('alias_name', $cityAliasName)->first();

                if ($state && $county && $city) {
                    $zips[] = $zipCode;
                    // Insert into the database
                    DB::table('zips')->insert([
                        'state_id' => $state->id,
                        'county_id' => $county->id,
                        'city_id' => $city->id,
                        'zip_code' => $zipCode,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
