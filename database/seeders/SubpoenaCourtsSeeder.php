<?php

namespace Database\Seeders;

use App\Models\SubpoenaCourt;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubpoenaCourtsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SubpoenaCourt::truncate();
        $courts = [
            ['county_name' => 'Alameda', 'courthouse_name' => 'Rene C. Davidson Courthouse', 'address' => '1225 Fallon St', 'city' => 'Oakland', 'state' => 'CA', 'zip_code' => '94612', 'phone_number' => '(510) 891-6000', 'filing_method' => 'Physical'],
            ['county_name' => 'Alpine', 'courthouse_name' => 'Alpine County Superior Court', 'address' => '14777 State Route 89', 'city' => 'Markleeville', 'state' => 'CA', 'zip_code' => '96120', 'phone_number' => '(530) 694-2113', 'filing_method' => 'Physical'],
            ['county_name' => 'Amador', 'courthouse_name' => 'Amador County Courthouse', 'address' => '500 Argonaut Lane', 'city' => 'Jackson', 'state' => 'CA', 'zip_code' => '95642', 'phone_number' => '(209) 257-2605', 'filing_method' => 'Physical'],
            ['county_name' => 'Butte', 'courthouse_name' => 'Butte County Courthouse', 'address' => '1 Court St', 'city' => 'Oroville', 'state' => 'CA', 'zip_code' => '95965', 'phone_number' => '(530) 532-7002', 'filing_method' => 'Physical'],
            ['county_name' => 'Calaveras', 'courthouse_name' => 'Calaveras County Superior Court', 'address' => '400 Government Center Dr', 'city' => 'San Andreas', 'state' => 'CA', 'zip_code' => '95249', 'phone_number' => '(209) 754-9800', 'filing_method' => 'Physical'],
            ['county_name' => 'Colusa', 'courthouse_name' => 'Colusa County Superior Court', 'address' => '532 Oak St', 'city' => 'Colusa', 'state' => 'CA', 'zip_code' => '95932', 'phone_number' => '(530) 458-5149', 'filing_method' => 'Physical'],
            ['county_name' => 'Contra Costa', 'courthouse_name' => 'Wakefield Taylor Courthouse', 'address' => '725 Court St', 'city' => 'Martinez', 'state' => 'CA', 'zip_code' => '94553', 'phone_number' => '(925) 608-1000', 'filing_method' => 'Physical'],
            ['county_name' => 'Del Norte', 'courthouse_name' => 'Del Norte County Superior Court', 'address' => '450 H St', 'city' => 'Crescent City', 'state' => 'CA', 'zip_code' => '95531', 'phone_number' => '(707) 464-8115', 'filing_method' => 'Physical'],
            ['county_name' => 'El Dorado', 'courthouse_name' => 'El Dorado County Superior Court', 'address' => '495 Main St', 'city' => 'Placerville', 'state' => 'CA', 'zip_code' => '95667', 'phone_number' => '(530) 621-6426', 'filing_method' => 'Physical'],
            ['county_name' => 'Fresno', 'courthouse_name' => 'Fresno County Superior Court', 'address' => '1100 Van Ness Ave', 'city' => 'Fresno', 'state' => 'CA', 'zip_code' => '93724', 'phone_number' => '(559) 457-2000', 'filing_method' => 'eFiling'],
            ['county_name' => 'Glenn', 'courthouse_name' => 'Glenn County Superior Court', 'address' => '526 W Sycamore St', 'city' => 'Willows', 'state' => 'CA', 'zip_code' => '95988', 'phone_number' => '(530) 934-6446', 'filing_method' => 'Physical'],
            ['county_name' => 'Humboldt', 'courthouse_name' => 'Humboldt County Superior Court', 'address' => '825 5th St', 'city' => 'Eureka', 'state' => 'CA', 'zip_code' => '95501', 'phone_number' => '(707) 445-7256', 'filing_method' => 'Physical'],
            ['county_name' => 'Imperial', 'courthouse_name' => 'Imperial County Superior Court', 'address' => '939 W Main St', 'city' => 'El Centro', 'state' => 'CA', 'zip_code' => '92243', 'phone_number' => '(760) 482-2200', 'filing_method' => 'Physical'],
            ['county_name' => 'Inyo', 'courthouse_name' => 'Inyo County Superior Court', 'address' => '168 N Edwards St', 'city' => 'Independence', 'state' => 'CA', 'zip_code' => '93526', 'phone_number' => '(760) 878-0215', 'filing_method' => 'Physical'],
            ['county_name' => 'Kern', 'courthouse_name' => 'Kern County Superior Court', 'address' => '1415 Truxtun Ave', 'city' => 'Bakersfield', 'state' => 'CA', 'zip_code' => '93301', 'phone_number' => '(661) 868-5393', 'filing_method' => 'eFiling'],
            ['county_name' => 'Kings', 'courthouse_name' => 'Kings County Superior Court', 'address' => '1640 Kings County Dr', 'city' => 'Hanford', 'state' => 'CA', 'zip_code' => '93230', 'phone_number' => '(559) 582-1010', 'filing_method' => 'Physical'],
            ['county_name' => 'Lake', 'courthouse_name' => 'Lake County Superior Court', 'address' => '255 N Forbes St', 'city' => 'Lakeport', 'state' => 'CA', 'zip_code' => '95453', 'phone_number' => '(707) 263-2374', 'filing_method' => 'Physical'],
            ['county_name' => 'Lassen', 'courthouse_name' => 'Lassen County Superior Court', 'address' => '2610 Riverside Dr', 'city' => 'Susanville', 'state' => 'CA', 'zip_code' => '96130', 'phone_number' => '(530) 251-8205', 'filing_method' => 'Physical'],
            ['county_name' => 'Los Angeles', 'courthouse_name' => 'Stanley Mosk Courthouse', 'address' => '111 N Hill St', 'city' => 'Los Angeles', 'state' => 'CA', 'zip_code' => '90012', 'phone_number' => '(213) 830-0800', 'filing_method' => 'eFiling'],
            ['county_name' => 'Madera', 'courthouse_name' => 'Madera County Superior Court', 'address' => '200 S G St', 'city' => 'Madera', 'state' => 'CA', 'zip_code' => '93637', 'phone_number' => '(559) 416-5599', 'filing_method' => 'Physical'],
            ['county_name' => 'Marin', 'courthouse_name' => 'Marin County Superior Court', 'address' => '3501 Civic Center Dr', 'city' => 'San Rafael', 'state' => 'CA', 'zip_code' => '94903', 'phone_number' => '(415) 444-7000', 'filing_method' => 'Physical'],
            ['county_name' => 'Mariposa', 'courthouse_name' => 'Mariposa County Superior Court', 'address' => '5088 Bullion St', 'city' => 'Mariposa', 'state' => 'CA', 'zip_code' => '95338', 'phone_number' => '(209) 966-2005', 'filing_method' => 'Physical'],
            ['county_name' => 'Mendocino', 'courthouse_name' => 'Mendocino County Superior Court', 'address' => '100 N State St', 'city' => 'Ukiah', 'state' => 'CA', 'zip_code' => '95482', 'phone_number' => '(707) 463-4664', 'filing_method' => 'Physical'],
            ['county_name' => 'Merced', 'courthouse_name' => 'Merced County Superior Court', 'address' => '2260 N St', 'city' => 'Merced', 'state' => 'CA', 'zip_code' => '95340', 'phone_number' => '(209) 725-4100', 'filing_method' => 'Physical'],
            ['county_name' => 'Modoc', 'courthouse_name' => 'Modoc County Superior Court', 'address' => '205 S East St', 'city' => 'Alturas', 'state' => 'CA', 'zip_code' => '96101', 'phone_number' => '(530) 233-6516', 'filing_method' => 'Physical'],
            ['county_name' => 'Mono', 'courthouse_name' => 'Mono County Superior Court', 'address' => '278 Main St', 'city' => 'Bridgeport', 'state' => 'CA', 'zip_code' => '93517', 'phone_number' => '(760) 932-5239', 'filing_method' => 'Physical'],
            ['county_name' => 'Monterey', 'courthouse_name' => 'Monterey County Superior Court', 'address' => '240 Church St', 'city' => 'Salinas', 'state' => 'CA', 'zip_code' => '93901', 'phone_number' => '(831) 775-5400', 'filing_method' => 'Physical'],
            ['county_name' => 'Napa', 'courthouse_name' => 'Napa County Superior Court', 'address' => '1111 3rd St', 'city' => 'Napa', 'state' => 'CA', 'zip_code' => '94559', 'phone_number' => '(707) 299-1100', 'filing_method' => 'Physical'],
            ['county_name' => 'Nevada', 'courthouse_name' => 'Nevada County Superior Court', 'address' => '201 Church St', 'city' => 'Nevada City', 'state' => 'CA', 'zip_code' => '95959', 'phone_number' => '(530) 265-1294', 'filing_method' => 'Physical'],
            ['county_name' => 'Orange', 'courthouse_name' => 'Orange County Superior Court', 'address' => '700 Civic Center Dr W', 'city' => 'Santa Ana', 'state' => 'CA', 'zip_code' => '92701', 'phone_number' => '(657) 622-6878', 'filing_method' => 'eFiling'],
            ['county_name' => 'Placer', 'courthouse_name' => 'Placer County Superior Court', 'address' => '10820 Justice Center Dr', 'city' => 'Roseville', 'state' => 'CA', 'zip_code' => '95678', 'phone_number' => '(916) 408-6000', 'filing_method' => 'Physical'],
            ['county_name' => 'Plumas', 'courthouse_name' => 'Plumas County Superior Court', 'address' => '520 Main St', 'city' => 'Quincy', 'state' => 'CA', 'zip_code' => '95971', 'phone_number' => '(530) 283-6232', 'filing_method' => 'Physical'],
            ['county_name' => 'Riverside', 'courthouse_name' => 'Riverside County Superior Court', 'address' => '4050 Main St', 'city' => 'Riverside', 'state' => 'CA', 'zip_code' => '92501', 'phone_number' => '(951) 777-3147', 'filing_method' => 'eFiling'],
            ['county_name' => 'Sacramento', 'courthouse_name' => 'Sacramento County Superior Court', 'address' => '720 9th St', 'city' => 'Sacramento', 'state' => 'CA', 'zip_code' => '95814', 'phone_number' => '(916) 874-5522', 'filing_method' => 'eFiling'],
            ['county_name' => 'San Benito', 'courthouse_name' => 'San Benito County Superior Court', 'address' => '450 4th St', 'city' => 'Hollister', 'state' => 'CA', 'zip_code' => '95023', 'phone_number' => '(831) 636-4057', 'filing_method' => 'Physical'],
            ['county_name' => 'San Bernardino', 'courthouse_name' => 'San Bernardino County Superior Court', 'address' => '351 N Arrowhead Ave', 'city' => 'San Bernardino', 'state' => 'CA', 'zip_code' => '92415', 'phone_number' => '(909) 708-8678', 'filing_method' => 'Physical'],
            ['county_name' => 'San Diego', 'courthouse_name' => 'San Diego County Superior Court', 'address' => '330 W Broadway', 'city' => 'San Diego', 'state' => 'CA', 'zip_code' => '92101', 'phone_number' => '(619) 844-2700', 'filing_method' => 'eFiling'],
            ['county_name' => 'San Francisco', 'courthouse_name' => 'San Francisco County Superior Court', 'address' => '400 McAllister St', 'city' => 'San Francisco', 'state' => 'CA', 'zip_code' => '94102', 'phone_number' => '(415) 551-4000', 'filing_method' => 'eFiling'],
            ['county_name' => 'San Joaquin', 'courthouse_name' => 'San Joaquin County Superior Court', 'address' => '180 E Weber Ave', 'city' => 'Stockton', 'state' => 'CA', 'zip_code' => '95202', 'phone_number' => '(209) 992-5555', 'filing_method' => 'Physical'],
            ['county_name' => 'San Luis Obispo', 'courthouse_name' => 'San Luis Obispo County Superior Court', 'address' => '1050 Monterey St', 'city' => 'San Luis Obispo', 'state' => 'CA', 'zip_code' => '93408', 'phone_number' => '(805) 781-5143', 'filing_method' => 'Physical'],
            ['county_name' => 'San Mateo', 'courthouse_name' => 'San Mateo County Superior Court', 'address' => '400 County Center', 'city' => 'Redwood City', 'state' => 'CA', 'zip_code' => '94063', 'phone_number' => '(650) 261-5100', 'filing_method' => 'eFiling'],
            ['county_name' => 'Santa Barbara', 'courthouse_name' => 'Santa Barbara County Superior Court', 'address' => '1100 Anacapa St', 'city' => 'Santa Barbara', 'state' => 'CA', 'zip_code' => '93101', 'phone_number' => '(805) 882-4520', 'filing_method' => 'eFiling'],
            ['county_name' => 'Santa Clara', 'courthouse_name' => 'Santa Clara County Superior Court', 'address' => '191 N 1st St', 'city' => 'San Jose', 'state' => 'CA', 'zip_code' => '95113', 'phone_number' => '(408) 882-2100', 'filing_method' => 'eFiling'],
            ['county_name' => 'Santa Cruz', 'courthouse_name' => 'Santa Cruz County Superior Court', 'address' => '701 Ocean St', 'city' => 'Santa Cruz', 'state' => 'CA', 'zip_code' => '95060', 'phone_number' => '(831) 420-2200', 'filing_method' => 'Physical'],
            ['county_name' => 'Shasta', 'courthouse_name' => 'Shasta County Superior Court', 'address' => '1500 Court St', 'city' => 'Redding', 'state' => 'CA', 'zip_code' => '96001', 'phone_number' => '(530) 225-5175', 'filing_method' => 'Physical'],
            ['county_name' => 'Sierra', 'courthouse_name' => 'Sierra County Superior Court', 'address' => '100 Courthouse Sq', 'city' => 'Downieville', 'state' => 'CA', 'zip_code' => '95936', 'phone_number' => '(530) 289-3698', 'filing_method' => 'Physical'],
            ['county_name' => 'Siskiyou', 'courthouse_name' => 'Siskiyou County Superior Court', 'address' => '311 4th St', 'city' => 'Yreka', 'state' => 'CA', 'zip_code' => '96097', 'phone_number' => '(530) 842-0411', 'filing_method' => 'Physical'],
            ['county_name' => 'Solano', 'courthouse_name' => 'Solano County Superior Court', 'address' => '600 Union Ave', 'city' => 'Fairfield', 'state' => 'CA', 'zip_code' => '94533', 'phone_number' => '(707) 207-7330', 'filing_method' => 'Physical'],
            ['county_name' => 'Sonoma', 'courthouse_name' => 'Sonoma County Superior Court', 'address' => '600 Administration Dr', 'city' => 'Santa Rosa', 'state' => 'CA', 'zip_code' => '95403', 'phone_number' => '(707) 521-6500', 'filing_method' => 'Physical'],
            ['county_name' => 'Stanislaus', 'courthouse_name' => 'Stanislaus County Superior Court', 'address' => '800 11th St', 'city' => 'Modesto', 'state' => 'CA', 'zip_code' => '95354', 'phone_number' => '(209) 530-3100', 'filing_method' => 'Physical'],
            ['county_name' => 'Sutter', 'courthouse_name' => 'Sutter County Superior Court', 'address' => '1175 Civic Center Blvd', 'city' => 'Yuba City', 'state' => 'CA', 'zip_code' => '95993', 'phone_number' => '(530) 822-3304', 'filing_method' => 'Physical'],
            ['county_name' => 'Tehama', 'courthouse_name' => 'Tehama County Superior Court', 'address' => '1740 Walnut St', 'city' => 'Red Bluff', 'state' => 'CA', 'zip_code' => '96080', 'phone_number' => '(530) 527-3563', 'filing_method' => 'Physical'],
            ['county_name' => 'Trinity', 'courthouse_name' => 'Trinity County Superior Court', 'address' => '11 Court St', 'city' => 'Weaverville', 'state' => 'CA', 'zip_code' => '96093', 'phone_number' => '(530) 623-1369', 'filing_method' => 'Physical'],
            ['county_name' => 'Tulare', 'courthouse_name' => 'Tulare County Superior Court', 'address' => '221 S Mooney Blvd', 'city' => 'Visalia', 'state' => 'CA', 'zip_code' => '93291', 'phone_number' => '(559) 730-5000', 'filing_method' => 'eFiling'],
            ['county_name' => 'Tuolumne', 'courthouse_name' => 'Tuolumne County Superior Court', 'address' => '60 N Washington St', 'city' => 'Sonora', 'state' => 'CA', 'zip_code' => '95370', 'phone_number' => '(209) 533-5563', 'filing_method' => 'Physical'],
            ['county_name' => 'Ventura', 'courthouse_name' => 'Ventura County Superior Court', 'address' => '800 S Victoria Ave', 'city' => 'Ventura', 'state' => 'CA', 'zip_code' => '93009', 'phone_number' => '(805) 289-8500', 'filing_method' => 'Physical'],
            ['county_name' => 'Yolo', 'courthouse_name' => 'Yolo County Superior Court', 'address' => '1000 Main St', 'city' => 'Woodland', 'state' => 'CA', 'zip_code' => '95695', 'phone_number' => '(530) 406-6700', 'filing_method' => 'eFiling'],
            ['county_name' => 'Yuba', 'courthouse_name' => 'Yuba County Superior Court', 'address' => '215 Fifth St', 'city' => 'Marysville', 'state' => 'CA', 'zip_code' => '95901', 'phone_number' => '(530) 740-1800', 'filing_method' => 'eFiling']
        ];

        DB::table('subpoena_courts')->insert($courts);
    }
}
