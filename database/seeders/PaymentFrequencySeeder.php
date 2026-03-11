<?php

namespace Database\Seeders;

use App\Models\PaymentFrequency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentFrequencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PaymentFrequency::truncate();
        $frequencies = [
            ['name' => 'Daily'],
            ['name' => 'Weekly'],
            ['name' => 'Bi-weekly'],
            ['name' => 'Monthly'],
        ];

        foreach ($frequencies as $frequency) {
            PaymentFrequency::create($frequency);
        }
    }
}
