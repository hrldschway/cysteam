<?php

namespace App\Console\Commands\PurchaseOrder;

use App\Models\PurchaseOrder;
use App\Services\Purchases\PurchaseOrderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalculatePurchaseOrderPayableAmounts extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'purchase-orders:recalculate-payable-amounts 
                            {--id= : Specific Purchase Order ID to recalculate}
                            {--from-date= : Recalculate from this date (Y-m-d format)}
                            {--to-date= : Recalculate to this date (Y-m-d format)}
                            {--dry-run : Show what would be changed without making actual changes}
                            {--batch-size=100 : Number of records to process at once}
                            {--force : Force the operation to run in production without confirmation}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Recalculate payable amounts for purchase orders based on receipt entries';

  protected $purchaseOrderService;

  /**
   * Create a new command instance.
   *
   * @param PurchaseOrderService $purchaseOrderService
   */
  public function __construct(PurchaseOrderService $purchaseOrderService)
  {
    parent::__construct();
    $this->purchaseOrderService = $purchaseOrderService;
  }

  /**
   * Execute the console command.
   *
   * @return int
   */
  public function handle()
  {
    $this->info('Starting Purchase Order Payable Amount Recalculation...');

    // Check if we're in production and need confirmation
    if (!$this->option('dry-run') && !$this->option('force') && app()->environment('production')) {
      if (!$this->confirm('You are about to recalculate payable amounts in PRODUCTION. This will modify live data. Are you sure you want to continue?')) {
        $this->info('Operation cancelled.');
        return 0;
      }
    }

    $query = $this->buildQuery();
    $totalCount = $query->count();

    if ($totalCount === 0) {
      $this->info('No purchase orders found matching the criteria.');
      return 0;
    }

    $this->info("Found {$totalCount} purchase order(s) to process.");

    $isDryRun = $this->option('dry-run');
    $batchSize = (int) $this->option('batch-size');

    if ($isDryRun) {
      $this->warn('DRY RUN MODE - No changes will be made to the database.');
    } elseif (app()->environment('production')) {
      $this->warn('PRODUCTION MODE - Changes will be made to live data.');
    }

    $processed = 0;
    $updated = 0;
    $errors = 0;

    $progressBar = $this->output->createProgressBar($totalCount);
    $progressBar->start();

    $query->chunk($batchSize, function ($purchaseOrders) use (&$processed, &$updated, &$errors, $isDryRun, $progressBar) {
      foreach ($purchaseOrders as $purchaseOrder) {
        try {
          $oldPayableAmount = $purchaseOrder->payable_amount;

          // Calculate new payable amount and round to 2 decimal places
          $newPayableAmount = $purchaseOrder->receiptEntries()
            ->selectRaw('SUM(purchase_order_items.discounted_price * receipt_entries.received_quantity) as total_payable')
            ->value('total_payable') ?? 0;

          // Round to 2 decimal places to match database precision
          $newPayableAmount = round($newPayableAmount, 2);

          $processed++;

          if ($oldPayableAmount != $newPayableAmount) {
            if (!$isDryRun) {
              $purchaseOrder->update(['payable_amount' => $newPayableAmount]);
            }

            $updated++;

            if ($isDryRun) {
              $this->line("\nPO #{$purchaseOrder->id}: " . number_format($oldPayableAmount, 2) . " -> " . number_format($newPayableAmount, 2) . " (would change)");
            }
          }
        } catch (\Exception $e) {
          $errors++;
          $this->error("\nError processing PO #{$purchaseOrder->id}: " . $e->getMessage());
        }

        $progressBar->advance();
      }
    });

    $progressBar->finish();

    $this->newLine(2);
    $this->info("Process completed!");
    $this->table(
      ['Metric', 'Count'],
      [
        ['Total Processed', $processed],
        ['Updated', $updated],
        ['Errors', $errors],
        ['Unchanged', $processed - $updated - $errors]
      ]
    );

    if ($isDryRun && $updated > 0) {
      $this->warn("Run without --dry-run to apply these changes.");
    }

    return $errors > 0 ? 1 : 0;
  }

  /**
   * Build the query based on command options
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  protected function buildQuery()
  {
    $query = PurchaseOrder::with(['receiptEntries.purchaseOrderItem']);

    // Specific Purchase Order ID
    if ($this->option('id')) {
      $query->where('id', $this->option('id'));
    }

    // Date range filter
    if ($this->option('from-date')) {
      $query->where('created_at', '>=', $this->option('from-date'));
    }

    if ($this->option('to-date')) {
      $query->where('created_at', '<=', $this->option('to-date') . ' 23:59:59');
    }

    // Only process purchase orders that have receipt entries with received quantities > 0
    $query->whereHas('receiptEntries', function ($q) {
      $q->where('received_quantity', '>', 0);
    });

    return $query;
  }
}
