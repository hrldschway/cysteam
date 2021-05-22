<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Customer;
use App\Models\Wallet;

class CustomerObserver
{
    public function created(Customer $customer)
    {
        $wallet = new Wallet;
        $wallet->partner_id = $customer->id;
        $wallet->partner_type = get_class($customer);
        $wallet->save();
    }
}
