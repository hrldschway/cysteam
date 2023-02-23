<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SI()
 * @method static static DR()
 * @method static static OR()
 */
final class PaymentReceiptType extends Enum
{
    const SI    =   'SI';
    const DR    =   'DR';
    const OR    =   'OR';
} 
