<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static BOOKING()
 * @method static static CART()
 * @method static static DUE_DATE()
 * @method static static DELIVERY_SCHEDULE()
 * @method static static WAREHOUSE()
 * @method static static PICKUP()
 * @method static static DELIVERED()
 * @method static static BAD_ORDER()
 * @method static static SALES_RETURN()
 * @method static static COUNTERING()
 * @method static static COLLECTION()
 * @method static static REMITTANCE()
 * @method static static BANK_DEPOSIT()
 * @method static static MATCH_POINT_VERIFICATION()
 */
final class NetworkFlowOperationType extends Enum
{
    const BOOKING = 'Booking';
    const CART = 'Cart';
    const DUE_DATE = 'Due Date';
    const DELIVERY_SCHEDULE = 'Delivery Schedule';
    const WAREHOUSE = 'Warehouse';
    const PICKUP = 'Pick Up';
    const DELIVERED = 'Delivered';
    const BAD_ORDER = 'Bad Order';
    const SALES_RETURN = 'Sales Return';
    const COUNTERING = 'Countering';
    const COLLECTION = 'Collection';
    const REMITTANCE = 'Remittance';
    const BANK_DEPOSIT = 'Bank Deposit';
    const MATCH_POINT_VERIFICATION = 'Match Point Verification';
}
