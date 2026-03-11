<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Court;
use Carbon\Carbon;
use Exception;
use League\Csv\Reader;

class CourtStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Court::truncate();

        // Path to the CSV file
        $file = storage_path('csv/court_states_list.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($file, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset
    
            // Iterate through each record
            foreach ($csv as $record) {
                Court::create([
                    'court_name'   => $record['Court Name'],
                    'jurisdiction' => $record['Jurisdiction/Branch'],
                    'address'      => $record['Address'],
                    'city_name'    => $record['City Name'],
                    'state'        => $record['State'],
                    'zip_code'     => $record['Zip Code'],
                    'county_name'  => $record['County Name'],
                    'court_level'  => $record['Court Level'],
                    'court_type'   => $record['Court Type'],
                    'affiliate'    => $record['Affiliate'],
                    'status'       => '1',
                    'custom'       => 0,
                    'created_at'   => now(), // Current timestamp
                    'updated_at'   => now(), // Current timestamp
                ]);
            }
    
            return response()->json(['message' => 'CSV data successfully imported!']);
        } catch (Exception $e) {
            // Handle the exception
            return response()->json(['error' => 'Error reading CSV file: ' . $e->getMessage()], 500);
        }
    }
}
