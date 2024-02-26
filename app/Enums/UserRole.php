<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SUPER_ADMIN()
 * @method static static MANAGER()
 * @method static static ADMIN()
 * @method static static CASHIER()
 * @method static static PURCHASER()
 * @method static static ACCOUNTANT()
 * @method static static SUPPLIER()
 * @method static static TRUCKING_POS_APP()
 * @method static static KITCHEN()
 * @method static static AGENT()
 * @method static static APPROVER()
 */
final class UserRole extends Enum
{
    const SUPER_ADMIN         = "Super Admin";
    const MANAGER             = "Manager";
    const ADMIN               = "Admin";
    const CASHIER             = "Cashier";
    const PURCHASER           = "Purchaser";
    const ACCOUNTANT          = "Accountant";
    const SUPPLIER            = "Supplier";
    const TRUCKING_POS_APP    = "Trucking POS App";
    const KITCHEN             = "Kitchen";
    const AGENT               = "Agent";
    const APPROVER            = "Approver";
}
