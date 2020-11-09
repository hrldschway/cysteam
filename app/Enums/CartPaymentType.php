<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static CREDIT()
 * @method static static TRUCKING()
 */
final class CartPaymentType extends Enum
{
    const CASH     = 'Cash';
    const CREDIT   = 'Credit';
    const TRUCKING = 'Trucking';
}
