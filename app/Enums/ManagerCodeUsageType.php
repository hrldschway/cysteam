<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DELETE()
 * @method static static CANCEL()
 * @method static static UPDATE()
 * @method static static APPROVED()
 * @method static static OVERRIDE()
 * @method static static RESTORE()
 * @method static static SUSPEND()
 * @method static static EXPORT()
 * @method static static UNLOCK()
 */
final class ManagerCodeUsageType extends Enum
{
    const DELETE     =    'Delete';
    const CANCEL     =    'Cancel';
    const UPDATE     =    'Update';
    const APPROVED   =    'Approved';
    const OVERRIDE   =    'Override';
    const RESTORE    =    'Restore';
    const SUSPEND    =    'Suspend';
    const EXPORT     =    'Export';
    const UNLOCK     =    'Unlock';
}
