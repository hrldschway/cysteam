<?php
// Todo: to remove this file
namespace App\Traits\Lending;

use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
use App\Enums\LoanState;
use Carbon\Carbon;
use App\Enums\RepaymentFrequencyEnum;

trait LoanHelperTrait
{
	public function getNewDueDate(CollectionTransaction $collectionTransaction, $newDueDateAt) {
		$carbonDate = Carbon::parse($collectionTransaction->due_date_at);
		$repaymentFrequency = $collectionTransaction->amortizationSchedule->loan->repayment_frequency;
		
		
		if ($repaymentFrequency === RepaymentFrequencyEnum::DAILY) {
			$newDueDateAt = $carbonDate->addDay();
		}elseif ($repaymentFrequency === RepaymentFrequencyEnum::WEEKLY) {
			$newDueDateAt = $carbonDate->addWeek();
		}elseif ($repaymentFrequency === RepaymentFrequencyEnum::BIMONTHLY) {
			$newDueDateAt = $carbonDate->day(15);
		}elseif ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
			$newDueDateAt = $carbonDate->addMonth();
		}

		return $newDueDateAt;
	}
}
