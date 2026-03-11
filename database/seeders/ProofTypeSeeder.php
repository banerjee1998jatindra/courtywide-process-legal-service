<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProofType;

class ProofTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProofType::truncate();
        $proofTypes = [
            [
                'name' => '3/30 Day Notice',
                'slug' => '3_30_day_notice',
                'type' => 'serving',
            ],
            [
                'name' => 'CA Summons POS-010',
                'slug' => 'ca_summons_pos_010',
                'type' => 'serving',
            ],
            [
                'name' => 'Subpoena',
                'slug' => 'subpoena',
                'type' => 'serving',
            ],
            [
                'name' => 'Small Claims',
                'slug' => 'small_claims',
                'type' => 'serving',
            ],
            [
                'name' => 'Levy/EWO',
                'slug' => 'levy_ewo',
                'type' => 'serving',
            ],
            [
                'name' => 'Opposing Party 1011',
                'slug' => 'opposing_party_1011',
                'type' => 'serving',
            ],
            [
                'name' => 'Court Notice',
                'slug' => 'court_notice',
                'type' => 'serving',
            ],
            [
                'name' => 'CA Family Summons',
                'slug' => 'ca_family_summons',
                'type' => 'serving',
            ],
            [
                'name' => 'Federal',
                'slug' => 'federal',
                'type' => 'serving',
            ],
            [
                'name' => 'Notary',
                'slug' => 'notary',
                'type' => 'serving',
            ],
            [
                'name' => 'Subpoena Domestication',
                'slug' => 'subpoena_domestication',
                'type' => 'subpoena',
            ],
        ];
        
        

        foreach ($proofTypes as $proofType) {
            ProofType::create(['name' => $proofType['name'], 'type' => $proofType['type'], 'slug' => $proofType['slug']]);
        }
    }
}
