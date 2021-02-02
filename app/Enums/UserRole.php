<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SUPER_ADMIN()
 * @method static static MANAGER()
 * @method static static ADMIN()
 * @method static static CASHIER()
 * @method static static TRUCKING()
 * @method static static PURCHASER()
 */
final class UserRole extends Enum
{
    const SUPER_ADMIN = "Super Admin";
    const MANAGER = "Manager";
    const ADMIN = "Admin";
    const CASHIER = "Cashier";
    const TRUCKING = "Trucking";
    const PURCHASER = 'Purchaser';
}
