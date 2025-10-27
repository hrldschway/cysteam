<?php

namespace App\Console\Commands\PurchaseOrder;

use App\Models\PurchaseOrderItem;
use App\Models\PurchaseOrder;
use App\Models\SupplierItemHistory;
use App\Models\SupplierItemDiscount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecomputeDiscountedPrices extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'purchase-order-items:recompute-discounted-prices 
                            {--id= : Specific Purchase Order Item ID to recompute}
                            {--purchase-order-id= : Recompute for specific Purchase Order ID}
                            {--from-date= : Recompute items from this date (Y-m-d format)}
                            {--to-date= : Recompute items to this date (Y-m-d format)}
                            {--process-all : Process ALL items instead of only inconsistent ones (slower)}
                            {--min-discount-rate=0 : Only process items with discount rate >= this value}
                            {--state= : Only process items with specific state (e.g., pending, confirmed)}
                            {--show-changes : Display before/after values for each changed item}
                            {--dry-run : Show what would be changed without making actual changes}
                            {--batch-size=100 : Number of records to process at once}
                            {--force : Force the operation to run in production without confirmation (required for automated deployments like Laravel Forge)}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Recompute discounted prices for purchase order items based on price and discount rate.
                              Uses historical supplier item prices and discounts when available.
                              
    PRICE RESOLUTION:
    - Uses supplier item history price closest to the purchase order item creation date
    - Falls back to current item price if no supplier item history is found
    
    DISCOUNT RESOLUTION:
    - Applies supplier item discount that was active when the price was set
    - Supports both percentage and fixed amount discounts
    - Fixed amount discounts are automatically converted to percentage based on price
    - Falls back to current discount rate if no supplier discount is found
    
    PERFORMANCE: By default, only processes items with inconsistent values (~1.2k items vs ~14k total).
    
    FILTERING OPTIONS:
    --process-all : Process ALL items instead of only inconsistent ones (much slower)
    --from-date/--to-date : Filter by purchase order creation date range  
    --min-discount-rate : Only process items with discount_rate >= specified value
    --state : Filter by item state (Completed, In Progress)
    --purchase-order-id : Process specific purchase order
    --id : Process specific item
    
    DISPLAY OPTIONS:
    --show-changes : Display detailed before/after values for each changed item
    --dry-run : Preview changes without making actual updates (safe for testing)
    --force : Skip production confirmation (required for automated deployments like Laravel Forge)
    
    EXAMPLES:
    # Default - only inconsistent records (RECOMMENDED)
    php artisan purchase-order-items:recompute-discounted-prices
    
    # Show detailed changes for specific purchase order
    php artisan purchase-order-items:recompute-discounted-prices --purchase-order-id=123 --show-changes
    
    # For Laravel Forge automated deployment
    php artisan purchase-order-items:recompute-discounted-prices --force';

  /**
   * Execute the console command.
   *
   * @return int
   */
  public function handle()
  {
    $this->info('Starting Purchase Order Item Discounted Price Recomputation...');

    // Show active filters
    $this->displayActiveFilters();

    // Environment and safety checks
    $this->displayEnvironmentInfo();

    // Check if we're in production and need confirmation
    if (!$this->option('dry-run') && !$this->option('force') && app()->environment('production')) {
      $this->warn('🚨 PRODUCTION ENVIRONMENT DETECTED');
      $this->line('This operation will modify live data in production.');
      $this->line('For automated deployments (Laravel Forge), use --force to skip this confirmation.');

      if (!$this->confirm('Are you sure you want to continue?')) {
        $this->info('Operation cancelled.');
        return 0;
      }
    }

    $query = $this->buildQuery();
    $totalCount = $query->count();

    if ($totalCount === 0) {
      $this->info('No purchase order items found matching the criteria.');
      return 0;
    }

    $this->info("Found {$totalCount} purchase order item(s) to process.");

    $isDryRun = $this->option('dry-run');
    $batchSize = (int) $this->option('batch-size');

    if ($isDryRun) {
      $this->warn('DRY RUN MODE - No changes will be made to the database.');
    } elseif (app()->environment('production')) {
      $this->warn('PRODUCTION MODE - Changes will be made to live data.');
    }

    // Track affected purchase orders and their before/after totals
    $affectedPurchaseOrders = [];

    // Get initial totals for affected purchase orders
    // Clone the query to avoid modifying the original, and remove the ORDER BY for distinct select
    $purchaseOrderIds = (clone $query)->reorder()->distinct()->pluck('purchase_order_id')->toArray();
    foreach ($purchaseOrderIds as $poId) {
      $po = PurchaseOrder::find($poId);
      if ($po) {
        $affectedPurchaseOrders[$poId] = [
          'id' => $poId,
          'old_total_cost' => $po->total_cost,
          'old_total_ordered_amount' => $po->total_ordered_amount,
          'updated_items' => 0,
        ];
      }
    }

    $processed = 0;
    $updated = 0;
    $errors = 0;
    $calculations = [];

    $progressBar = $this->output->createProgressBar($totalCount);
    $progressBar->start();

    $query->chunk($batchSize, function ($purchaseOrderItems) use (&$processed, &$updated, &$errors, &$calculations, &$affectedPurchaseOrders, $isDryRun, $progressBar) {
      foreach ($purchaseOrderItems as $item) {
        try {
          $oldDiscount = $item->discount;
          $oldDiscountedPrice = $item->discounted_price;
          $oldDiscountRate = $item->discount_rate;

          // Get the appropriate price and discount rate based on supplier item history
          $priceData = $this->getPriceAndDiscountFromSupplierHistory($item);
          $price = $priceData['price'];
          $discountRate = $priceData['discount_rate'];

          // Calculate discount and discounted price
          // If supplier discount is a fixed amount, use exact amount to avoid rounding errors
          if ($priceData['used_discount'] && isset($priceData['discount_info']) && !$priceData['discount_info']['is_percentage']) {
            // Fixed amount discount - use exact value
            $newDiscount = (float) $priceData['discount_info']['value'];
            $newDiscountedPrice = round($price - $newDiscount, 2);
          } else {
            // Percentage discount - calculate from rate
            $newDiscount = round($price * ($discountRate / 100), 2);
            $newDiscountedPrice = round($price - $newDiscount, 2);
          }

          $processed++;

          // Check if values need updating (avoid floating point precision issues)
          $discountChanged = abs($oldDiscount - $newDiscount) > 0.01;
          $discountedPriceChanged = abs($oldDiscountedPrice - $newDiscountedPrice) > 0.01;
          $discountRateChanged = abs($oldDiscountRate - $discountRate) > 0.01;

          if ($discountChanged || $discountedPriceChanged || $discountRateChanged) {
            if (!$isDryRun) {
              DB::transaction(function () use ($item, $newDiscount, $newDiscountedPrice, $discountRate) {
                $item->update([
                  'discount' => $newDiscount,
                  'discounted_price' => $newDiscountedPrice,
                  'discount_rate' => $discountRate
                ]);
              });
            }

            $updated++;

            // Track which purchase order this item belongs to
            if (isset($affectedPurchaseOrders[$item->purchase_order_id])) {
              $affectedPurchaseOrders[$item->purchase_order_id]['updated_items']++;
            }

            $calculations[] = [
              'item_id' => $item->id,
              'purchase_order_id' => $item->purchase_order_id,
              'price' => $price,
              'old_discount_rate' => $oldDiscountRate,
              'new_discount_rate' => $discountRate,
              'old_discount' => $oldDiscount,
              'new_discount' => $newDiscount,
              'old_discounted_price' => $oldDiscountedPrice,
              'new_discounted_price' => $newDiscountedPrice,
              'used_supplier_history' => $priceData['used_history'],
              'used_supplier_discount' => $priceData['used_discount'],
              'is_fixed_discount' => $priceData['used_discount'] && isset($priceData['discount_info']) && !$priceData['discount_info']['is_percentage'],
            ];

            // Display before/after changes
            $this->displayItemChanges($item, $price, $discountRate, $oldDiscount, $newDiscount, $oldDiscountedPrice, $newDiscountedPrice, $isDryRun, $priceData);
          }
        } catch (\Exception $e) {
          $errors++;
          $this->error("\nError processing Item #{$item->id}: " . $e->getMessage());
          Log::error("Purchase Order Item Discount Recomputation Error", [
            'item_id' => $item->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
          ]);
        }

        $progressBar->advance();
      }
    });

    $progressBar->finish();
    $this->newLine(2);

    // Get updated totals for affected purchase orders
    foreach ($affectedPurchaseOrders as $poId => &$poData) {
      if ($poData['updated_items'] > 0) {
        // Refresh the model to get updated calculations
        $po = PurchaseOrder::find($poId);
        if ($po) {
          $poData['new_total_cost'] = $po->total_cost;
          $poData['new_total_ordered_amount'] = $po->total_ordered_amount;
          $poData['cost_difference'] = $poData['new_total_cost'] - $poData['old_total_cost'];
          $poData['ordered_amount_difference'] = $poData['new_total_ordered_amount'] - $poData['old_total_ordered_amount'];
        }
      }
    }

    // Display summary
    $this->displaySummary($processed, $updated, $errors, $isDryRun);

    // Display purchase order totals impact
    $this->displayPurchaseOrderTotals($affectedPurchaseOrders, $isDryRun);

    // Log the operation
    $this->logOperation($processed, $updated, $errors, $isDryRun, $calculations, $affectedPurchaseOrders);

    return $errors > 0 ? 1 : 0;
  }

  /**
   * Build the query based on command options
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  protected function buildQuery()
  {
    $query = PurchaseOrderItem::query()
      ->with(['supplierItem', 'supplierItem.supplierItemHistories', 'supplierItem.supplierItemDiscounts']) // Eager load relationships
      ->whereNotNull('price')
      ->whereNotNull('discount_rate')
      ->where('price', '>', 0);

    // Apply all specific filters first

    // Filter by specific item ID
    if ($itemId = $this->option('id')) {
      $query->where('id', $itemId);
    }

    // Filter by purchase order ID
    if ($purchaseOrderId = $this->option('purchase-order-id')) {
      $query->where('purchase_order_id', $purchaseOrderId);
    }

    // Filter by date range (using purchase order created_at)
    if ($fromDate = $this->option('from-date')) {
      $query->whereHas('purchaseOrder', function ($q) use ($fromDate) {
        $q->where('created_at', '>=', $fromDate);
      });
    }

    if ($toDate = $this->option('to-date')) {
      $query->whereHas('purchaseOrder', function ($q) use ($toDate) {
        $q->where('created_at', '<=', $toDate . ' 23:59:59');
      });
    }

    // Filter by minimum discount rate (only process items with meaningful discounts)
    if ($minDiscountRate = $this->option('min-discount-rate')) {
      $query->where('discount_rate', '>=', $minDiscountRate);
    }

    // Filter by item state
    if ($state = $this->option('state')) {
      $query->where('state', $state);
    }

    // AFTER applying all other filters, apply the inconsistent filter to the remaining subset
    // By default, only process inconsistent records (most efficient filter)
    // Use --process-all to override this behavior
    if (!$this->option('process-all')) {
      // Apply the inconsistent filter as an additional WHERE condition
      // This ensures it works with all previous filters
      $query->where(function ($subQuery) {
        $subQuery->whereRaw('
                    ABS(
                        discount - (
                            CAST(REPLACE(REPLACE(price, "₱", ""), ",", "") AS DECIMAL(10,2)) * (discount_rate / 100)
                        )
                    ) > 0.01
                ')
          ->orWhereRaw('
                    ABS(
                        discounted_price - (
                            CAST(REPLACE(REPLACE(price, "₱", ""), ",", "") AS DECIMAL(10,2)) - 
                            (CAST(REPLACE(REPLACE(price, "₱", ""), ",", "") AS DECIMAL(10,2)) * (discount_rate / 100))
                        )
                    ) > 0.01
                ');
      });
    }

    return $query->orderBy('id');
  }

  /**
   * Display active filters and processing mode
   */
  protected function displayActiveFilters()
  {
    $filters = [];

    // Check processing mode
    if (!$this->option('process-all')) {
      $this->line('🚀 <fg=green>OPTIMIZED MODE:</fg=green> Processing only items with inconsistent values (default behavior)');
      $this->line('   Use --process-all to process all items instead (slower)');
    } else {
      $this->warn('⚠️  PROCESSING ALL ITEMS: This will be slower than the default optimized mode');
    }

    // Collect active filters
    if ($this->option('id')) {
      $filters[] = "Item ID: " . $this->option('id');
    }

    if ($this->option('purchase-order-id')) {
      $filters[] = "Purchase Order ID: " . $this->option('purchase-order-id');
    }

    if ($this->option('from-date')) {
      $filters[] = "From Date: " . $this->option('from-date');
    }

    if ($this->option('to-date')) {
      $filters[] = "To Date: " . $this->option('to-date');
    }

    if ($this->option('state')) {
      $filters[] = "State: " . $this->option('state');
    }

    if ($this->option('min-discount-rate') > 0) {
      $filters[] = "Min Discount Rate: " . $this->option('min-discount-rate') . "%";
    }

    // Display active filters
    if (!empty($filters)) {
      $this->line('📋 <fg=cyan>Active Filters:</fg=cyan> ' . implode(', ', $filters));
    }
  }

  /**
   * Display environment and safety information
   */
  protected function displayEnvironmentInfo()
  {
    $environment = app()->environment();
    $isDryRun = $this->option('dry-run');
    $isForced = $this->option('force');

    // Environment indicator
    if ($environment === 'production') {
      if ($isDryRun) {
        $this->line('🌍 <fg=yellow>Environment:</fg=yellow> Production (DRY RUN - no changes will be made)');
      } elseif ($isForced) {
        $this->line('🌍 <fg=red>Environment:</fg=red> Production (FORCED - automated deployment mode)');
      } else {
        $this->line('🌍 <fg=red>Environment:</fg=red> Production (confirmation required)');
      }
    } else {
      $this->line('🌍 <fg=green>Environment:</fg=green> ' . ucfirst($environment));
    }
  }

  /**
   * Display before/after changes for an item
   *
   * @param \App\Models\PurchaseOrderItem $item
   * @param float $price
   * @param float $discountRate
   * @param float $oldDiscount
   * @param float $newDiscount
   * @param float $oldDiscountedPrice
   * @param float $newDiscountedPrice
   * @param bool $isDryRun
   * @param array $priceData
   */
  protected function displayItemChanges($item, $price, $discountRate, $oldDiscount, $newDiscount, $oldDiscountedPrice, $newDiscountedPrice, $isDryRun, $priceData = [])
  {
    // Always show changes when --show-changes is specified, or when processing a small number of items
    $shouldShowChanges = $this->option('show-changes') || $this->option('id') || ($this->option('purchase-order-id') && !$this->option('process-all'));

    if (!$shouldShowChanges) {
      return;
    }

    // Create a nice table-like display
    $this->newLine();
    $this->line("📝 <fg=cyan>Item #{$item->id}</fg=cyan> - Purchase Order #{$item->purchase_order_id}");
    $this->line("   💰 Price: <fg=yellow>₱{$price}</fg=yellow>");
    
    // Show if using historical price or supplier discount
    if (!empty($priceData['used_history'])) {
      $this->line("      <fg=green>✓ Using historical price from supplier item history</fg=green>");
    }
    if (!empty($priceData['used_discount'])) {
      $discountInfo = $priceData['discount_info'];
      if ($discountInfo['is_percentage']) {
        $this->line("      <fg=green>✓ Applying supplier item discount: {$discountInfo['value']}% ({$discountInfo['description']})</fg=green>");
      } else {
        $this->line("      <fg=green>✓ Applying supplier item discount: ₱{$discountInfo['value']} ({$discountInfo['description']})</fg=green>");
      }
    }
    
    // Show discount rate change
    $oldDiscountRate = $item->discount_rate;
    if (abs($oldDiscountRate - $discountRate) > 0.01) {
      $this->line("   🔢 Discount Rate: <fg=red>{$oldDiscountRate}%</fg=red> → <fg=green>{$discountRate}%</fg=green>");
    } else {
      $this->line("   🔢 Discount Rate: <fg=yellow>{$discountRate}%</fg=yellow>");
    }

    // Show discount change
    if (abs($oldDiscount - $newDiscount) > 0.01) {
      $this->line("   🏷️  Discount: <fg=red>₱{$oldDiscount}</fg=red> → <fg=green>₱{$newDiscount}</fg=green>");
    } else {
      $this->line("   🏷️  Discount: ₱{$newDiscount} (no change)");
    }

    // Show discounted price change
    if (abs($oldDiscountedPrice - $newDiscountedPrice) > 0.01) {
      $this->line("   💸 Final Price: <fg=red>₱{$oldDiscountedPrice}</fg=red> → <fg=green>₱{$newDiscountedPrice}</fg=green>");
    } else {
      $this->line("   💸 Final Price: ₱{$newDiscountedPrice} (no change)");
    }

    // Show the calculation
    if (isset($priceData['discount_info']) && !$priceData['discount_info']['is_percentage']) {
      // Fixed amount discount - show exact discount amount
      $fixedDiscount = (float) $priceData['discount_info']['value'];
      $calculatedFinalPrice = round($price - $fixedDiscount, 2);
      $this->line("   🧮 Calculation: ₱{$price} - ₱{$fixedDiscount} (fixed discount) = ₱{$calculatedFinalPrice}");
    } else {
      // Percentage discount - show standard calculation
      $calculatedDiscount = round($price * ($discountRate / 100), 2);
      $calculatedFinalPrice = round($price - $calculatedDiscount, 2);
      $this->line("   🧮 Calculation: ₱{$price} - (₱{$price} × {$discountRate}%) = ₱{$price} - ₱{$calculatedDiscount} = ₱{$calculatedFinalPrice}");
    }

    if ($isDryRun) {
      $this->line("   ⚠️  <fg=yellow>DRY RUN - Changes will be applied when run without --dry-run</fg=yellow>");
    } else {
      $this->line("   ✅ <fg=green>Changes saved to database</fg=green>");
    }
  }

  /**
   * Display operation summary
   *
   * @param int $processed
   * @param int $updated
   * @param int $errors
   * @param bool $isDryRun
   */
  protected function displaySummary($processed, $updated, $errors, $isDryRun)
  {
    $this->info("=== Summary ===");
    $this->info("Processed: {$processed} items");
    $this->info("Updated: {$updated} items");

    if ($errors > 0) {
      $this->error("Errors: {$errors} items");
    } else {
      $this->info("Errors: {$errors} items");
    }

    if ($isDryRun) {
      $this->warn("This was a DRY RUN - no actual changes were made.");
    } else {
      $this->info("All changes have been saved to the database.");
    }
  }

  /**
   * Display purchase order totals before and after changes
   *
   * @param array $affectedPurchaseOrders
   * @param bool $isDryRun
   */
  protected function displayPurchaseOrderTotals($affectedPurchaseOrders, $isDryRun)
  {
    // Filter only purchase orders with updated items
    $updatedPOs = array_filter($affectedPurchaseOrders, function ($po) {
      return $po['updated_items'] > 0;
    });

    if (empty($updatedPOs)) {
      return;
    }

    $this->newLine();
    $this->info("=== Purchase Order Totals Impact ===");

    foreach ($updatedPOs as $poData) {
      $this->newLine();
      $this->line("📦 <fg=cyan>Purchase Order #{$poData['id']}</fg=cyan> - {$poData['updated_items']} item(s) updated");

      // Total Cost
      $this->line("   💰 <fg=yellow>Total Cost:</fg=yellow>");
      $oldCost = number_format($poData['old_total_cost'], 2);
      $newCost = number_format($poData['new_total_cost'], 2);
      $costDiff = $poData['cost_difference'];

      if (abs($costDiff) > 0.01) {
        $diffFormatted = number_format(abs($costDiff), 2);
        $diffSymbol = $costDiff > 0 ? '+' : '-';
        $diffColor = $costDiff > 0 ? 'red' : 'green';
        $this->line("      Before: <fg=red>₱{$oldCost}</fg=red>");
        $this->line("      After:  <fg=green>₱{$newCost}</fg=green>");
        $this->line("      Change: <fg={$diffColor}>{$diffSymbol}₱{$diffFormatted}</fg={$diffColor}>");
      } else {
        $this->line("      ₱{$newCost} (no change)");
      }

      // Total Ordered Amount
      $this->line("   📊 <fg=yellow>Total Ordered Amount:</fg=yellow>");
      $oldOrdered = number_format($poData['old_total_ordered_amount'], 2);
      $newOrdered = number_format($poData['new_total_ordered_amount'], 2);
      $orderedDiff = $poData['ordered_amount_difference'];

      if (abs($orderedDiff) > 0.01) {
        $diffFormatted = number_format(abs($orderedDiff), 2);
        $diffSymbol = $orderedDiff > 0 ? '+' : '-';
        $diffColor = $orderedDiff > 0 ? 'red' : 'green';
        $this->line("      Before: <fg=red>₱{$oldOrdered}</fg=red>");
        $this->line("      After:  <fg=green>₱{$newOrdered}</fg=green>");
        $this->line("      Change: <fg={$diffColor}>{$diffSymbol}₱{$diffFormatted}</fg={$diffColor}>");
      } else {
        $this->line("      ₱{$newOrdered} (no change)");
      }
    }

    if ($isDryRun) {
      $this->newLine();
      $this->warn("⚠️  DRY RUN - These totals show projected changes. Run without --dry-run to apply them.");
    }
  }

  /**
   * Log the operation details
   *
   * @param int $processed
   * @param int $updated
   * @param int $errors
   * @param bool $isDryRun
   * @param array $calculations
   * @param array $affectedPurchaseOrders
   */
  protected function logOperation($processed, $updated, $errors, $isDryRun, $calculations, $affectedPurchaseOrders = [])
  {
    $logData = [
      'command' => 'purchase-order-items:recompute-discounted-prices',
      'processed' => $processed,
      'updated' => $updated,
      'errors' => $errors,
      'dry_run' => $isDryRun,
      'options' => [
        'id' => $this->option('id'),
        'purchase-order-id' => $this->option('purchase-order-id'),
        'from-date' => $this->option('from-date'),
        'to-date' => $this->option('to-date'),
        'process-all' => $this->option('process-all'),
        'inconsistent-only' => !$this->option('process-all'), // Log the actual behavior
        'min-discount-rate' => $this->option('min-discount-rate'),
        'state' => $this->option('state'),
        'batch-size' => $this->option('batch-size'),
      ],
      'sample_calculations' => array_slice($calculations, 0, 5), // Log first 5 calculations as samples
      'affected_purchase_orders' => array_filter($affectedPurchaseOrders, function ($po) {
        return $po['updated_items'] > 0;
      }),
    ];

    if ($isDryRun) {
      Log::info('Purchase Order Item Discounted Price Recomputation (DRY RUN)', $logData);
    } else {
      Log::info('Purchase Order Item Discounted Price Recomputation Completed', $logData);
    }
  }

  /**
   * Get the price and discount rate from supplier item history and discounts
   * based on purchase order item creation date
   * Falls back to the item's current price and discount rate if not found
   *
   * @param \App\Models\PurchaseOrderItem $item
   * @return array ['price' => float, 'discount_rate' => float, 'used_history' => bool, 'used_discount' => bool, 'discount_info' => array]
   */
  protected function getPriceAndDiscountFromSupplierHistory($item)
  {
    $result = [
      'price' => (float) str_replace(['₱', ','], '', $item->price),
      'discount_rate' => (float) $item->discount_rate,
      'used_history' => false,
      'used_discount' => false,
      'discount_info' => null,
    ];

    // Check if item has a supplier_item_id
    if (!$item->supplier_item_id) {
      // No supplier item, use current values
      return $result;
    }

    // Get the creation date of the purchase order item
    $createdAt = $item->created_at;

    // Find the closest supplier item history record that was created on or before the purchase order item
    $supplierItemHistory = SupplierItemHistory::where('supplier_item_id', $item->supplier_item_id)
      ->where('created_at', '<=', $createdAt)
      ->orderBy('created_at', 'desc')
      ->first();

    // If found, use the historical price
    if ($supplierItemHistory) {
      $result['price'] = (float) $supplierItemHistory->price;
      $result['used_history'] = true;
      
      // Now check for supplier item discount created on or before the supplier item history
      // This ensures we use the discount that was active when the price was set
      $supplierItemDiscount = SupplierItemDiscount::where('supplier_item_id', $item->supplier_item_id)
        ->where('created_at', '<=', $supplierItemHistory->created_at)
        ->orderBy('created_at', 'desc')
        ->first();

      if ($supplierItemDiscount) {
        $result['used_discount'] = true;
        
        if ($supplierItemDiscount->is_percentage) {
          // Discount is a percentage
          $result['discount_rate'] = (float) $supplierItemDiscount->discount;
          $result['discount_info'] = [
            'value' => $supplierItemDiscount->discount,
            'is_percentage' => true,
            'description' => $supplierItemDiscount->description ?? 'Supplier discount',
          ];
        } else {
          // Discount is a fixed amount - convert to percentage based on the price
          $fixedDiscount = (float) $supplierItemDiscount->discount;
          $result['discount_rate'] = $result['price'] > 0 ? round(($fixedDiscount / $result['price']) * 100, 2) : 0;
          $result['discount_info'] = [
            'value' => $fixedDiscount,
            'is_percentage' => false,
            'description' => $supplierItemDiscount->description ?? 'Supplier discount',
          ];
        }
      }
    } else {
      // No historical price found, but check if there's a supplier discount
      $supplierItemDiscount = SupplierItemDiscount::where('supplier_item_id', $item->supplier_item_id)
        ->where('created_at', '<=', $createdAt)
        ->orderBy('created_at', 'desc')
        ->first();

      if ($supplierItemDiscount) {
        $result['used_discount'] = true;
        
        if ($supplierItemDiscount->is_percentage) {
          $result['discount_rate'] = (float) $supplierItemDiscount->discount;
          $result['discount_info'] = [
            'value' => $supplierItemDiscount->discount,
            'is_percentage' => true,
            'description' => $supplierItemDiscount->description ?? 'Supplier discount',
          ];
        } else {
          $fixedDiscount = (float) $supplierItemDiscount->discount;
          $result['discount_rate'] = $result['price'] > 0 ? round(($fixedDiscount / $result['price']) * 100, 2) : 0;
          $result['discount_info'] = [
            'value' => $fixedDiscount,
            'is_percentage' => false,
            'description' => $supplierItemDiscount->description ?? 'Supplier discount',
          ];
        }
      }
    }

    return $result;
  }
}
