<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use Kreait\Firebase\Firestore;

class FirebaseCustomerJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    
    protected $firestore;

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
    public function __construct(Firestore $firestore)
    {
        parent::__construct();
        $this->firestore = $firestore;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $firestoreDatabase = $this->firestore->database();

        $customers = Customer::all();
        foreach ($customers as $customer) {
            $myCustomer = [
                "id" => $customer->id,
                "name" => $customer->personnel_name,
                "contact_number" => $customer->contact_number,
				"street" => $customer->street,
                "email" => $customer->email,
                "credit_limit" => $customer->credit_limit
            ];

            $docRef = $firestoreDatabase->collection('sprintydigital')->document(env('BUSINESS_CODE'))->collection('customers')->document($customer->id);
            $snapshot = $docRef->snapshot();
            if (!$snapshot->exists()) {
                $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/customers')->document($customer->id)->set($myCustomer);
            }
        }

        return  "Customers sync to firebase";
    }
}
