<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DRAFT()
 * @method static static PUBLISHED()
 * @method static static ON_HOLD()
 * @method static static EXPIRED()
 */
final class InventoryState extends Enum
{
    const DRAFT =                "Draft";
    const PUBLISHED =            "Published";
    const EXPIRED =              "Expired";
}
