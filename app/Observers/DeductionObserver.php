<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Traits\WalletTrait;
use App\Models\Deduction;
use App\Enums\WalletTransactionType;

class DeductionObserver
{
    use WalletTrait;
    public function created(Deduction $deduction)
    {
        $this->transaction($deduction, $deduction->customer, WalletTransactionType::FUND());
    }
}
