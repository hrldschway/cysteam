<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Draft()
 * @method static static Active()
 * @method static static OnProcess()
 * @method static static Pending()
 * @method static static Cancel()
 */
final class ProjectStatus extends Enum
{
    const Draft =   "Draft";
    const Active =   "Active";
    const OnProcess = "On Process";
    const Pending = "Pending";
    const Cancel = "Cancel";
}
