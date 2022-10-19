<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static CLOSED()
 * @method static static COMPLETED()
 */
final class TaskState extends Enum
{
    const IN_PROGRESS =   'IN PROGRESS';
    const CLOSED =   'CLOSED';
    const COMPLETED = 'COMPLETED';
}

