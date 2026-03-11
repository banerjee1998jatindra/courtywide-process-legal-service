<?php

namespace Database\Seeders;

use App\Models\County;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class CountySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        County::truncate();
        $csvFilePath = storage_path('csv/serving_zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            $counties = [];

            foreach ($csv as $record) {
                $countyName = $record['County'];
                $stateName = $record['StateFullName'];

                $state = State::where('name', $stateName)->first();

                if ($state && !in_array($countyName, $counties)) {
                    $counties[] = $countyName;

                    // Insert into the database
                    DB::table('counties')->insert([
                        'name' => $countyName,
                        'state_id' => $state->id,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
