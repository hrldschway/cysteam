<?php

namespace App\Models\Presenters;

use App\Enums\BorrowerApplicationState;
use App\Models\Borrower;

trait BorrowerApplicationPresenter
{
  public function hasAttribute($attribute)
  {
    return in_array($attribute, $this->fillable) ||
      in_array($attribute, $this->guarded);
  }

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
    return $this->loan->borrower->name;
  }

  public function getCompanyAttribute(): string
  {
    return $this->loan->borrower->company ?? '';
  }
}
