<?php

namespace App\Services\Database;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class QueryReplayService
{
  /**
   * Replay an array of SQL statements within a single transaction.
   * Temporarily disables foreign key checks.
   *
   * @param array $queries
   * @return bool
   * @throws Exception
   */
  public function replay(array $queries): bool
  {
    DB::beginTransaction();

    try {
      // Disable foreign key checks (MySQL-specific)
      DB::statement('SET FOREIGN_KEY_CHECKS=0');

      foreach ($queries as $query) {
        if (!is_string($query) || trim($query) === '') {
          throw new Exception("Invalid SQL statement detected.");
        }

        DB::statement($query);
      }

      // Re-enable foreign key checks
      DB::statement('SET FOREIGN_KEY_CHECKS=1');

      DB::commit();
      return true;
    } catch (Exception $e) {
      DB::rollBack();

      // Ensure FK checks are re-enabled even after failure
      try {
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
      } catch (Exception $inner) {
        Log::error('Failed to re-enable foreign key checks: ' . $inner->getMessage());
      }

      Log::error('Query replay failed: ' . $e->getMessage(), [
        'queries' => $queries,
        'exception' => $e
      ]);

      throw $e;
    }
  }
}
