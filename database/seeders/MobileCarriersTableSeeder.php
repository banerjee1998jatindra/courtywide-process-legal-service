<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MobileCarrier;

class MobileCarriersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MobileCarrier::truncate();

        $carriers = [
            ['name' => 'AT&T', 'default_email' => '{number}@mms.att.net'],
            ['name' => 'Boost Mobile', 'default_email' => '{number}@myboostmobile.com'],
            ['name' => 'C-Spire', 'default_email' => '{number}@cspire1.com'],
            ['name' => 'Consumer Cellular', 'default_email' => '{number}@mailmymobile.net'],
            ['name' => 'Cricket', 'default_email' => '{number}@mms.cricketwireless.net'],
            ['name' => 'Google Fi', 'default_email' => '{number}@msg.fi.google.com'],
            ['name' => 'H2O Wireless', 'default_email' => '{number}@mms.att.net'],
            ['name' => 'Metro by T-Mobile', 'default_email' => '{number}@mymetropcs.com'],
            ['name' => 'Mint Mobile', 'default_email' => '{number}@mailmymobile.net'],
            ['name' => 'Page Plus', 'default_email' => '{number}@mypixmessages.com'],
            ['name' => 'Republic Wireless', 'default_email' => '{number}@text.republicwireless.com'],
            ['name' => 'Simple Mobile', 'default_email' => '{number}@smtext.com'],
            ['name' => 'Sprint', 'default_email' => '{number}@pm.sprint.com'],
            ['name' => 'T-Mobile', 'default_email' => '{number}@tmomail.net'],
            ['name' => 'Ting', 'default_email' => '{number}@tmomail.net'],
            ['name' => 'Tracfone', 'default_email' => '{number}@mmst5.tracfone.com'],
            ['name' => 'Ultra Mobile', 'default_email' => '{number}@mailmymobile.net'],
            ['name' => 'U.S. Cellular', 'default_email' => '{number}@mms.uscc.net'],
            ['name' => 'U.S. Mobile', 'default_email' => '{number}@mypixmessages.com'],
            ['name' => 'Verizon', 'default_email' => '{number}@vzwpix.com'],
            ['name' => 'Virgin Mobile', 'default_email' => '{number}@vmpix.com'],
            ['name' => 'Visible', 'default_email' => '{number}@vzwpix.com'],
            ['name' => 'Xfinity Mobile', 'default_email' => '{number}@mypixmessages.com'],
        ];

        foreach ($carriers as $carrier) {
            MobileCarrier::create($carrier);
        }
    }
}
