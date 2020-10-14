<?php

namespace App\Rules;

use App\Models\PurchaseOrder;
use Illuminate\Contracts\Validation\Rule;

class MedicineUnique implements Rule
{
    public $purchaseOrder;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder =  $purchaseOrder;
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
        return $this->purchaseOrder->purchaseOrderItems()
            ->where('medicine_id', $value)->count() === 0;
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
