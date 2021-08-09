<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static BOOKING()
 * @method static static POS_APP()
 */
final class CartModule extends Enum
{
    const BOOKING = 'Booking';
    const POS_APP = 'Pos_App';
}
