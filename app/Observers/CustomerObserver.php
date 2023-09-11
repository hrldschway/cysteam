<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Collection;
use App\Models\Customer;
use App\Models\Payable;
use App\Models\SyncFirestore;
use App\Models\Wallet;
use App\Traits\FirestoreTrait;

class CustomerObserver
{
    use FirestoreTrait;

    public function created(Customer $customer)
    {
        $payable = new Payable();
        $payable->partner_id = $customer->id;
        $payable->partner_type = Customer::class;
        $payable->balance = 0;
        $payable->last_payment = 0;
        $payable->save();

        $wallet = new Wallet;
        $wallet->partner_id = $customer->id;
        $wallet->partner_type = get_class($customer);
        $wallet->save();

        $collection = new Collection([
            'customer_id' => $customer->id,
            'balance' => 0,
            'last_payment' => 0,
        ]);
        $collection->save();

        $syncFirestore = new SyncFirestore([
            'source_id' => $customer->id,
            'source_type' => Customer::class,
            'event' => 'create',
            'is_sync' => false
        ]);
        $syncFirestore->save();

        if (env('APP_ENABLED') == 1) {
            $this->updateCustomerInFirestore($customer);
        }
    }

    public function updated(Customer $customer)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateCustomerInFirestore($customer);
        }

        $syncFirestore = new SyncFirestore([
            'source_id' => $customer->id,
            'source_type' => Customer::class,
            'event' => 'update',
            'is_sync' => false
        ]);
        $syncFirestore->save();
    }
}
