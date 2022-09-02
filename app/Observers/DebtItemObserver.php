<?php declare(strict_types = 1);

namespace App\Observers;
use App\Models\DebtItem;
use Illuminate\Log\Logger;
use Illuminate\Support\Facades\Log;

class DebtObserver
{

    public function created(DebtItem $debtItem)
    {
        dd($debtItem);
        if ($debtItem) {
            $debt = $debtItem->debt;
            $debt->amount_due += $debtItem->total;
            dd($debt);
            $debt->save();
        }
    }
}
