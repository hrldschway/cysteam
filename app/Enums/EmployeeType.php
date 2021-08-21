<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CONTRACT()
 * @method static static FULL_TIME()
 * @method static static INTERNSHIP()
 * @method static static PART_TIME()
 * @method static static SEASONAL()
 * @method static static VOLUNTEER()
 * @method static static FIXED_TERM_CONTRACT()
 * @method static static SECONDMENT()
 */
final class EmployeeType extends Enum
{
    const CONTRACT =   "Contract";
    const FULL_TIME =  "Full Time";
    const INTERNSHIP = "Internship";
    const PART_TIME =  "Part Time";
    const SEASONAL =   "Seasonal";
    const VOLUNTEER =  "Volunteer";
    const FIXED_TERM_CONTRACT = "Fixed Term Contract";
    const SECONDMENT = "Secondment";
}
