<?php

namespace App\Models\Presenters;

use App\Enums\BorrowerApplicationState;
use App\Models\Borrower;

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

    public function getPersonnelNameAttribute(): string
    {
        $borrower = Borrower::find($this->loan->borrower_id);
        
        return $borrower->personnel_name;
    }

    public function getCompanyAttribute(): string
    {
        $borrower = Borrower::find($this->loan->borrower_id);
        
        return $borrower->company;
    }
}
