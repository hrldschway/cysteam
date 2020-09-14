<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DRAFT()
 * @method static static ACTIVE()
 * @method static static ON_PROCESS()
 * @method static static PENDING()
 * @method static static CANCEL()
 */
final class ProjectState extends Enum
{
    const DRAFT =   "Draft";
    const ACTIVE =   "Active";
    const ON_PROCESS = "On Process";
    const PENDING = "Pending";
    const CANCEL = "Cancel";
}
