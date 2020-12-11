<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Customer::insert([
            'personnel_name' => 'Princemark Drugmark',
            'company' => 'Princemark Drugmark',
            'details' => 'Drug Distributor',
            'address' => 'Puerto Princesa City',
            'contact_number' => 12345678901,
            'email' => 'princemark@drugmark.com',
            'tin' => 123456789,
            'mode_of_payment' => 'Cash',
            'credit_limit' => '500',
        ]);

        Customer::factory()->times(20)->create();
    }
}
