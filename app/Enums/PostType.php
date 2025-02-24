<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ANNOUNCEMENT()
 * @method static static ARTICLE()
 * @method static static EVENT()
 * @method static static PROMOTION()
 * @method static static FAQ()
 * @method static static GUIDE()
 * @method static static NEWS()
 * @method static static POLICY()
 */
final class PostType extends Enum
{
    const ANNOUNCEMENT  =   'Announcement';
    const ARTICLE       =   'Article';
    const EVENT         =   'Event';
    const PROMOTION     =   'Promotion';
    const FAQ           =   'FAQ';
    const GUIDE         =   'Guide';
    const NEWS          =   'News';
    const POLICY        =   'Policy';
}
