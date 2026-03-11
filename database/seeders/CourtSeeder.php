<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Court;
use Illuminate\Support\Facades\File;

class CourtSeeder extends Seeder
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
        $file = storage_path('csv/courts.csv');

        // Open the file for reading
        $csvData = fopen($file, 'r');

        // Skip the header row
        $header = fgetcsv($csvData);

        // Iterate over each row in the CSV
        while ($row = fgetcsv($csvData)) {
            Court::create([
                'court_name'   => $row[1],
                'jurisdiction' => $row[2],
                'address'      => $row[3],
                'city_name'    => $row[4],
                'state'        => $row[5],
                'zip_code'     => $row[6],
                'county_name'  => $row[7],
                'court_level'  => $row[8],
                'court_type'   => $row[9],
                'affiliate'    => $row[10],
                'status'       => '1',
                'custom'       => 0,
                'created_at'   => $row[12],
                'updated_at'   => $row[13],
            ]);
        }

        // Close the file
        fclose($csvData);
    }
}
