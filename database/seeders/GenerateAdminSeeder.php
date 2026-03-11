<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\admin;

class GenerateAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        admin::truncate();
        // Insert into admin table and retrieve the ID
        $admin = admin::create([
            'verified' => true,
            'owner_id' => NULL,
            'ldmax_id' => 2457,
            'open_credit' => 0,
            'organization_name' => 'Countrywide Process',
            'password' => Hash::make('admin'), // Encrypt the password
            'name' => 'Admin',
            'email' => 'admin@legalcrm.com',
            'phone' => '688485858',
            'role' => admin::ROLE_SUPER_ADMIN,
            'attorney' => '0',
            'open_credit_verify' => true,
            'quickbooks_customer_id' => 4380,
        ]);

        // Insert into admin_info table with the ID from the admin insert
        DB::table('admin_info')->insert([
            'admin_id' => $admin->id,
            'type_of_account' => 'Insurance Company',
            'account_name' => 'ADMIN',
            'address' => 'Impedit ullam quos',
            'billing_name' => 'ADMIN',
            'billing_email' => 'admin@legalcrm.com',
            'billing_phone' => '688485858',
            'billing_state' => 'LA',
            'billing_city' => 'California',
            'zip' => '90001',
            'billing_code_on_invoice' => 'No',
            'payment_token' => '894cae24-f5c1-4e22-98a4-d983cf0c3f85',
            'stax_customer_id' => '0b7a3b6b-96bc-4ae7-9b50-e2bafc33c3d7',
            'payment_type' => '0',
            'referral' => 'Mail or Email Promotion',
            'referral_other' => 'asdasd',
            'created_at' => '2023-10-31 07:19:50',
            'updated_at' => '2024-07-01 21:32:35',
        ]);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
