<?php

namespace App\Enums;

use App\Models\Customer;
use App\Models\Supplier;
use BenSampo\Enum\Enum;

/**
 * @method static static CUSTOMER()
 * @method static static SUPPLIER()
 */
final class PayablePartnerType extends Enum
{
    const CUSTOMER = Customer::class;
    const SUPPLIER = Supplier::class;
}
