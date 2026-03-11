<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        State::truncate();
        $csvFilePath = storage_path('csv/serving_zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            $states = [];
            $statecodes = [];

            foreach ($csv as $record) {
                $stateName = $record['StateFullName'];
                $stateCode = $record['State'];

                if (!in_array($stateName, $states) && !in_array($stateCode, $statecodes)) {
                    $states[] = $stateName;
                    $statecodes[] = $stateCode;

                    // Insert into the database
                    DB::table('states')->insert([
                        'name' => $stateName,
                        'code' => $stateCode,
                    ]);
                }
            }
        } catch (Exception $e) {
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
