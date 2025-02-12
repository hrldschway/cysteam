<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CASH()
 * @method static static ONLINE()
 * @method static static CREDIT()
 * @method static static DATED_CHECK()
 * @method static static POST_DATEST_CHEQUE()
 * @method static static GCASH()
 * @method static static PAYMAYA()
 * @method static static MONEYGMENT()
 * @method static static PAYPAL()
 * @method static static COINS()
 * @method static static DRAGONPAY()
 * @method static static FOOD_PANDA()
 */
final class ModeOfPayment extends Enum
{
    const CASH 					=	"Cash";
    const ONLINE				=   "Online";
    const CREDIT 				=   "Credit";
    const DATED_CHECK 			=   "Dated Check";
    const POST_DATEST_CHEQUE 	=  	"Post-Dated Cheque";
	const GCASH 				= 	"GCASH";
	const PAYMAYA 				= 	"PAYMAYA";
	const MONEYGMENT 			= 	"MONEYGMENT";
	const PAYPAL 				= 	"PAYPAL";
	const COINS 				= 	"COINS";
	const DRAGONPAY 			= 	"DRAGONPAY";
	const FOOD_PANDA 			= 	"FOOD PANDA";
}
