<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PURCHASE_REQUEST_SUMMARY()
 */
final class DocumentHistoryTypeEnum extends Enum
{
  const PURCHASE_REQUEST_SUMMARY = 'Purchase Request Summary';
  const REMAINING_PURCHASE_ORDER = 'Remaining Purchase Order';
  const STATEMENT_OF_ACCOUNT     = 'Statement Of Account';
  const MATERIAL_RECEIVING_REPORT_SUMMARY = 'Material Receiving Reports';
}
