<?php

namespace App\Console\Commands;

use App\Models\PurchaseOrder;
use App\Models\ReceiptEntryInventory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CorrectPurchaseOrderPayableAmounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purchase-order:correct-payable-amounts 
                            {--dry-run : Run the command without making any changes}
                            {--purchase-order-id= : Correct specific purchase order by ID}
                            {--limit=100 : Limit the number of purchase orders to process}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Correct purchase order payable_amount values to align with total non-free receipt entry inventories';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $purchaseOrderId = $this->option('purchase-order-id');
        $limit = (int) $this->option('limit');

        $this->info('Starting Purchase Order Payable Amount Correction...');
        $this->info($dryRun ? 'Running in DRY RUN mode - no changes will be made' : 'Running in LIVE mode - changes will be applied');
        $this->newLine();

        // Validate specific purchase order if provided
        if ($purchaseOrderId && !PurchaseOrder::find($purchaseOrderId)) {
            $this->error("Purchase Order with ID {$purchaseOrderId} not found.");
            return 1;
        }

        $query = PurchaseOrder::with(['purchaseOrderItems'])
            ->whereNotNull('payable_amount')
            ->where('payable_amount', '>', 0);

        if ($purchaseOrderId) {
            $query->where('id', $purchaseOrderId);
            $this->info("Processing specific Purchase Order ID: {$purchaseOrderId}");
        } else {
            $query->limit($limit);
            $this->info("Processing up to {$limit} purchase orders");
        }

        $purchaseOrders = $query->get();
        
        if ($purchaseOrders->isEmpty()) {
            $this->warn('No purchase orders found matching the criteria.');
            return 0;
        }

        $this->info("Found {$purchaseOrders->count()} purchase orders to analyze");
        $this->newLine();

        // Show confirmation prompt for live runs
        if (!$dryRun && !$this->confirm('Are you sure you want to proceed with updating the payable amounts?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $correctedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;
        $corrections = [];

        $progressBar = $this->output->createProgressBar($purchaseOrders->count());
        $progressBar->start();

        foreach ($purchaseOrders as $purchaseOrder) {
            try {
                $result = $this->processPurchaseOrder($purchaseOrder, $dryRun);
                
                if ($result['corrected']) {
                    $correctedCount++;
                    $corrections[] = [
                        'id' => $purchaseOrder->id,
                        'purchase_order_no' => $purchaseOrder->purchase_order_no ?? 'N/A',
                        'old_amount' => $result['old_amount'],
                        'new_amount' => $result['new_amount'],
                        'difference' => $result['new_amount'] - $result['old_amount']
                    ];
                } else {
                    $skippedCount++;
                }
                
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("\nError processing Purchase Order ID {$purchaseOrder->id}: " . $e->getMessage());
                
                // Log the error for debugging
                Log::error('Purchase Order Payable Amount Correction Error', [
                    'purchase_order_id' => $purchaseOrder->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Summary
        $this->info('=== SUMMARY ===');
        $this->info("Total processed: {$purchaseOrders->count()}");
        $this->info("Corrected: {$correctedCount}");
        $this->info("Skipped (already correct): {$skippedCount}");
        $this->info("Errors: {$errorCount}");

        // Show detailed corrections if any
        if (!empty($corrections)) {
            $this->newLine();
            $this->info('=== CORRECTIONS DETAILS ===');
            
            $headers = ['PO ID', 'PO Number', 'Old Amount', 'New Amount', 'Difference'];
            $rows = [];
            
            foreach ($corrections as $correction) {
                $rows[] = [
                    $correction['id'],
                    $correction['purchase_order_no'],
                    number_format($correction['old_amount'], 2),
                    number_format($correction['new_amount'], 2),
                    number_format($correction['difference'], 2)
                ];
            }
            
            $this->table($headers, $rows);
        }

        if ($dryRun && $correctedCount > 0) {
            $this->warn("\nThis was a dry run. To apply changes, run the command without --dry-run option.");
        }

        return $errorCount > 0 ? 1 : 0;
    }

    /**
     * Process a single purchase order
     *
     * @param PurchaseOrder $purchaseOrder
     * @param bool $dryRun
     * @return array
     */
    private function processPurchaseOrder(PurchaseOrder $purchaseOrder, bool $dryRun): array
    {
        // Check if this purchase order has any receipt entry inventories
        if (!$this->hasReceiptEntryInventories($purchaseOrder)) {
            return ['corrected' => false, 'reason' => 'no_receipt_inventories'];
        }

        // Get the correct total amount from non-free receipt entry inventories
        $correctTotal = $this->calculateCorrectPayableAmount($purchaseOrder);
        
        $currentPayableAmount = (float) $purchaseOrder->payable_amount;
        $difference = abs($correctTotal - $currentPayableAmount);

        // Only process if there's a significant difference (accounting for floating point precision)
        if ($difference < 0.01) {
            return ['corrected' => false, 'reason' => 'already_correct'];
        }

        // Get detailed breakdown for verbose output
        $breakdown = $this->getReceiptInventoryBreakdown($purchaseOrder);

        $this->newLine();
        $this->info("Purchase Order ID: {$purchaseOrder->id}");
        $this->info("  Purchase Order No: " . ($purchaseOrder->purchase_order_no ?? 'N/A'));
        $this->info("  Current payable_amount: " . number_format($currentPayableAmount, 2));
        $this->info("  Correct amount (non-free receipt inventories): " . number_format($correctTotal, 2));
        $this->info("  Difference: " . number_format($difference, 2));
        
        // Show breakdown if verbose
        if ($this->getOutput()->isVerbose()) {
            $this->info("  Receipt Entry Inventory Breakdown:");
            $this->info("    Total records: {$breakdown['total_records']}");
            $this->info("    Free items: {$breakdown['free_items']['count']} items, amount: " . number_format($breakdown['free_items']['total_amount'], 2));
            $this->info("    Non-free items: {$breakdown['non_free_items']['count']} items, amount: " . number_format($breakdown['non_free_items']['total_amount'], 2));
            $this->info("    Batched items: {$breakdown['batched_items']['count']} items, amount: " . number_format($breakdown['batched_items']['total_amount'], 2));
            $this->info("    Unbatched items: {$breakdown['unbatched_items']['count']} items, amount: " . number_format($breakdown['unbatched_items']['total_amount'], 2));
        }

        if (!$dryRun) {
            DB::transaction(function () use ($purchaseOrder, $correctTotal) {
                $purchaseOrder->payable_amount = $correctTotal;
                $purchaseOrder->save();
            });
            
            $this->info("  ✓ Updated successfully");
        } else {
            $this->info("  → Would be updated (dry run)");
        }

        return ['corrected' => true, 'old_amount' => $currentPayableAmount, 'new_amount' => $correctTotal];
    }

    /**
     * Calculate the correct payable amount for a purchase order
     *
     * @param PurchaseOrder $purchaseOrder
     * @return float
     */
    private function calculateCorrectPayableAmount(PurchaseOrder $purchaseOrder): float
    {
        $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->pluck('id');
        
        // Calculate total from receipt entry inventories that are not free
        // This includes both batched and non-batched inventories
        $total = ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrderItemIds)
            ->where('is_free', false)
            ->sum(DB::raw('purchase_price * quantity'));

        return (float) $total;
    }

    /**
     * Get detailed breakdown of receipt entry inventories for debugging
     *
     * @param PurchaseOrder $purchaseOrder
     * @return array
     */
    private function getReceiptInventoryBreakdown(PurchaseOrder $purchaseOrder): array
    {
        $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->pluck('id');
        
        $inventories = ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrderItemIds)
            ->selectRaw('
                is_free,
                batch,
                COUNT(*) as count,
                SUM(quantity) as total_quantity,
                SUM(purchase_price * quantity) as total_amount
            ')
            ->groupBy('is_free', 'batch')
            ->get();

        $breakdown = [
            'total_records' => 0,
            'free_items' => ['count' => 0, 'total_amount' => 0],
            'non_free_items' => ['count' => 0, 'total_amount' => 0],
            'batched_items' => ['count' => 0, 'total_amount' => 0],
            'unbatched_items' => ['count' => 0, 'total_amount' => 0]
        ];

        foreach ($inventories as $inventory) {
            $breakdown['total_records'] += $inventory->count;
            
            if ($inventory->is_free) {
                $breakdown['free_items']['count'] += $inventory->count;
                $breakdown['free_items']['total_amount'] += $inventory->total_amount;
            } else {
                $breakdown['non_free_items']['count'] += $inventory->count;
                $breakdown['non_free_items']['total_amount'] += $inventory->total_amount;
            }

            if ($inventory->batch !== null) {
                $breakdown['batched_items']['count'] += $inventory->count;
                $breakdown['batched_items']['total_amount'] += $inventory->total_amount;
            } else {
                $breakdown['unbatched_items']['count'] += $inventory->count;
                $breakdown['unbatched_items']['total_amount'] += $inventory->total_amount;
            }
        }

        return $breakdown;
    }

    /**
     * Validate that the purchase order has receipt entry inventories
     *
     * @param PurchaseOrder $purchaseOrder
     * @return bool
     */
    private function hasReceiptEntryInventories(PurchaseOrder $purchaseOrder): bool
    {
        $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->pluck('id');
        
        return ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrderItemIds)->exists();
    }
}
