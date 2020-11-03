<?php

namespace App\Rules;

use App\Models\PurchaseRequest;
use Illuminate\Contracts\Validation\Rule;

class MedicineUnique implements Rule
{
    public $purchaseRequest;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(PurchaseRequest $purchaseRequest)
    {
        $this->purchaseRequest =  $purchaseRequest;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return $this->purchaseRequest->purchaseRequestItems()
            ->where('medicine_id', $value)->where('supplier_id', request()->get('supplier_id'))->count() === 0;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The medicine has a purchase order already.';
    }
}
