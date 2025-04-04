<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Carbon\Carbon;

class CartReferenceNumber implements Rule
{
  protected $userId;

  public function __construct($userId)
  {
    $this->userId = $userId;
  }

  /**
   * Determine if the validation rule passes.
   */
  public function passes($attribute, $value)
  {
    $pattern = '/^CRT-(\d{8})-(\d+)$/';

    if (!preg_match($pattern, $value, $matches)) {
      return false;
    }

    // Extract date and user ID from reference number
    $datePart = $matches[1] ?? null;
    $userIdPart = $matches[2] ?? null;

    // Validate if the date part is a valid date (YYYYMMDD format)
    if (!$this->isValidDate($datePart)) {
      return false;
    }

    // Validate that the user ID matches the expected user ID
    return $userIdPart == $this->userId;
  }

  /**
   * Check if the given date string is a valid date in YYYYMMDD format.
   */
  private function isValidDate($date)
  {
    return Carbon::createFromFormat('Ymd', $date) !== false;
  }

  /**
   * Get the validation error message.
   */
  public function message()
  {
    return 'The :attribute must follow the format CRT-YYYYMMDD-USERID with a valid date.';
  }
}
