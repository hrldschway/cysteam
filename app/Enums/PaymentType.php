<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static CHECK()
 * @method static static ONLINE()
 */
final class PaymentType extends Enum
{
    const CASH = 'Cash';
    const CHECK = 'Check';
    const ONLINE = 'Online';
}
