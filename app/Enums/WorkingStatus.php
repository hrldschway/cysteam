<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static EMPLOYEE()
 * @method static static GOVERNMENT_EMPLOYEE()
 * @method static static OVERSEAS_WORKER()
 * @method static static UNEMPLOYED()
 * @method static static PENSIONER()
 * @method static static OWNER()
 * @method static static STUDENT()
 */
final class WorkingStatus extends Enum
{
    const EMPLOYEE =   'Employee';
    const GOVERNMENT_EMPLOYEE =   'Government Employee';
    const PRIVATE_SECTOR_EMPLOYEE = 'Private Sector Employee';
    const OWNER = 'Owner';
    const PENSIONER = 'Pensioner';
    const OVERSEAS_WORKER = 'Overseas Worker';
    const STUDENT = 'Student';
}
