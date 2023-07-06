<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static COLLECTED_WITH_CASH()
 * @method static static COLLECTED_WITH_CHECK()
 * @method static static COLLECTED_WITH_ONLINE()
 * @method static static COLLECTION_FAILED()
 */
final class NFOCollectionState extends Enum
{
    const COLLECTED_WITH_CASH   =   'Collected with cash';
    const COLLECTED_WITH_CHECK  =   'Collected with check';
    const COLLECTED_WITH_ONLINE  =   'Collected with online';
    const COLLECTION_FAILED     =   'Collection failed';
}
