<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ServingCountyTableSeeder extends Seeder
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

            $counties = [];

            foreach ($csv as $record) {
                $countyName = $record['county'];

                if (!in_array($countyName, $counties)) {
                    $counties[] = $countyName;

                    // Insert into the database
                    DB::table('serving_county')->insert([
                        'name' => $countyName,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
