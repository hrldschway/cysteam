<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Customer;
use App\Models\Payable;
use App\Models\Wallet;

class CustomerObserver
{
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
    }

    public function retrieved(Customer $customer)
    {
        if($customer->payable()->doesntExist()) {
            $payable = new Payable();
            $payable->partner_id = $customer->id;
            $payable->partner_type = Customer::class;
            $payable->balance = 0;
            $payable->last_payment = 0;
            $payable->save();
        }
    }
}
