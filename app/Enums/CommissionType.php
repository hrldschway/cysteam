<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SALES_TARGET()
 * @method static static ITEM_SALES()
 * @method static static PRINCIPAL_SALES()
 * @method static static ITEM_MERCHANDISING()
 * @method static static ITEM_QUANTITY()
 * @method static static ON_HAND_DISTRIBUTION()
 * @method static static ITEM_PLACEMENT()
 * @method static static ITEM_BAD_ORDER()
 * @method static static ITEM_SALES_RETURN()
 * @method static static MUNICIPALITY_SALES()
 * @method static static BARANGAY_SALES()
 * @method static static BARANGAY_BUYING_ACCOUNT()
 * @method static static BUYING_ACCOUNT_SALES()
 * @method static static BUYING_ACCOUNT()
 * @method static static ACTIVE_BUYING_ACCOUNT()
 * @method static static NEW_BUYING_ACCOUNT()
 * @method static static COLLECTION_EFFICIENCY()
 * @method static static CASH_SALES_EFFICIENCY()
 * @method static static SALES_TARGET_OVERALL()
 * @method static static ITEM_SALES_OVERALL()
 * @method static static ITEM_BAD_ORDER_OVERALL()
 * @method static static COLLECTION_EFFICIENCY_OVERALL()
 * @method static static ORDER_DELIVERY_EFFICIENCY()
 * @method static static COMPLETE_ATTENDANCE()
 */
final class CommissionType extends Enum
{
    const SALES_TARGET                      =    'SALES TARGET';
    const ITEM_SALES                        =    'ITEM SALES';
    const PRINCIPAL_SALES                   =    'PRINCIPAL SALES';
    const ITEM_MERCHANDISING                =    'ITEM MERCHANDISING';
    const ITEM_QUANTITY                     =    'ITEM QUANTITY';
    const ON_HAND_DISTRIBUTION              =    'ON HAND DISTRIBUTION';
    const ITEM_PLACEMENT                    =    'ITEM PLACEMENT';
    const ITEM_BAD_ORDER                    =    'ITEM BAD ORDER';
    const ITEM_SALES_RETURN                 =    'ITEM SALES RETURN';
    const MUNICIPALITY_SALES                =    'MUNICIPALITY SALES';
    const BARANGAY_SALES                    =    'BARANGAY SALES';
    const BARANGAY_BUYING_ACCOUNT           =    'BARANGAY BUYING ACCOUNT';
    const BUYING_ACCOUNT_SALES              =    'BUYING ACCOUNT SALES';
    const BUYING_ACCOUNT                    =    'BUYING ACCOUNT';
    const ACTIVE_BUYING_ACCOUNT             =    'ACTIVE BUYING ACCOUNT';
    const NEW_BUYING_ACCOUNT                =    'NEW BUYING ACCOUNT';
    const COLLECTION_EFFICIENCY             =    'COLLECTION EFFICIENCY';
    const CASH_SALES_EFFICIENCY             =    'CASH SALES EFFICIENCY';
    const SALES_TARGET_OVERALL              =    'SALES TARGET OVERALL';
    const ITEM_SALES_OVERALL                =    'ITEM SALES OVERALL';
    const ITEM_BAD_ORDER_OVERALL            =    'ITEM BAD ORDER OVERALL';
    const COLLECTION_EFFICIENCY_OVERALL     =    'COLLECTION EFFICIENCY OVERALL';
    const ORDER_DELIVERY_EFFICIENCY         =    'ORDER DELIVERY EFFICIENCY';
    const COMPLETE_ATTENDANCE               =    'COMPLETE ATTENDANCE';
}
