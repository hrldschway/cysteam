<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LOGO()
 * @method static static NAME()
 * @method static static ABBREVIATION()
 * @method static static ADDRESS()
 * @method static static TEL_NO()
 * @method static static MOBILE_NO()
 * @method static static EMAIL()
 */
final class CompanyDetailType extends Enum
{
    const LOGO                                 = 'Logo';
    const NAME                                 = 'Name';
    const ABBREVIATION                         = 'Abbreviation';
    const ADDRESS                              = 'Address';
    const TELEPHONE_NO                         = 'Telephone No';
    const MOBILE_NO                            = 'Mobile No';
    const EMAIL                                = 'Email';
}
