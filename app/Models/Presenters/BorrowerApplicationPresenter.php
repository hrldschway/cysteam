<?php

namespace App\Models\Presenters;

use App\Enums\BorrowerApplicationState;

trait BorrowerApplicationPresenter
{
    public function getIsApprovedAttribute(): bool
    {
        return $this->state === BorrowerApplicationState::APPROVED;
    }

    public function getIsInProgressAttribute(): bool
    {
        return $this->state === BorrowerApplicationState::IN_PROGRESS;
    }

    public function getIsRejectedAttribute(): bool
    {
        return $this->state === BorrowerApplicationState::REJECTED;
    }

    public function getCustomerAttribute(): string
    {
        return $this->loan->select('borrower_id')->first()->customer;
    }
}
