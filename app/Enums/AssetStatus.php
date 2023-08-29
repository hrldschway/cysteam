<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ACTIVE()
 * @method static static MAINTENANCE()
 * @method static static DECOMMISSIONED()
 * @method static static INACTIVE()
 */
final class AssetStatus extends Enum
{
    const ACTIVE            =   'Active';
    const MAINTENANCE       =   'Maintenance';
    const DECOMMISSIONED    =   'Decommissioned';
    const INACTIVE          =   'Inactive';
}
