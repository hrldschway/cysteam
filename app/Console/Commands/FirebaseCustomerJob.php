<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;

class FirebaseCustomerJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    
    protected $database;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:app-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create customers in firebase relatime database for apps connected';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->database = app('firebase.database');
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $customers = Customer::all();
        $refinedCustomers = [];
        foreach ($customers as $customer) {
            array_push(
                $refinedCustomers,
                [
                    "id" => $customer->id,
                    "name" => $customer->personnel_name,
                    "street" => $customer->street,
                    "contact_number" => $customer->contact_number,
                    "email" => $customer->email,
                    "credit_limit" => $customer->credit_limit,
                    "created_at" => $customer->created_at,
                    "updated_at" => $customer->updated_at,
                ]
            );
        }
        
        $this->database->getReference('customers')->set($refinedCustomers);

        return  "Customers sync to firebase";
    }
}
