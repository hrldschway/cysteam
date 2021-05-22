<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FUND()
 * @method static static LESS()
 */
final class WalletTransactionType extends Enum
{
    const FUND = 'fund';
    const LESS = 'less';
}
