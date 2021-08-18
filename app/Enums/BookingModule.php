<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Booking()
 * @method static static Quotation()
 */
final class BookingModule extends Enum
{
    const BOOKING =   'Booking';
    const QUOTATION =   'Quotation';
}
