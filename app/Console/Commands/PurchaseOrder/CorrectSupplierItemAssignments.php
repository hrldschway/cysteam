<?php

namespace App\Console\Commands\PurchaseOrder;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\SupplierItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CorrectSupplierItemAssignments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purchase-order:correct-supplier-items 
                            {--dry-run : Run the command without making any changes}
                            {--purchase-order-id= : Correct specific purchase order by ID}
                            {--limit=100 : Limit the number of purchase orders to process}
                            {--force : Force the operation without confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Correct purchase order items with supplier items that do not match the purchase order supplier';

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
        $force = $this->option('force');

        $this->info('Starting Purchase Order Supplier Item Assignment Correction...');
        $this->info($dryRun ? 'Running in DRY RUN mode - no changes will be made' : 'Running in LIVE mode - changes will be applied');
        $this->newLine();

        // Validate specific purchase order if provided
        if ($purchaseOrderId && !PurchaseOrder::find($purchaseOrderId)) {
            $this->error("Purchase Order with ID {$purchaseOrderId} not found.");
            return 1;
        }

        // Get purchase order items with mismatched supplier items
        $mismatchedItems = $this->findMismatchedSupplierItems($purchaseOrderId, $limit);
        
        if ($mismatchedItems->isEmpty()) {
            $this->info('No purchase order items with mismatched supplier items found.');
            return 0;
        }

        $this->info("Found {$mismatchedItems->count()} purchase order items with mismatched supplier items.");
        $this->newLine();

        // Show summary of issues
        $this->displayMismatchSummary($mismatchedItems);

        // Confirm before proceeding (unless dry-run or force)
        if (!$dryRun && !$force) {
            if (!$this->confirm('Do you want to proceed with the corrections?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        // Process corrections
        $correctionResults = $this->correctSupplierItemAssignments($mismatchedItems, $dryRun);

        // Display results
        $this->displayResults($correctionResults, $dryRun);

        return 0;
    }

    /**
     * Find purchase order items with mismatched supplier items
     */
    private function findMismatchedSupplierItems($purchaseOrderId = null, $limit = 100)
    {
        $query = PurchaseOrderItem::query()
            ->with(['purchaseOrder:id,supplier_id,purchase_order_no', 'supplierItem:id,supplier_id', 'item:id,name'])
            ->whereHas('supplierItem')
            ->whereHas('purchaseOrder')
            ->whereRaw('EXISTS (
                SELECT 1 FROM supplier_items si 
                JOIN purchase_orders po ON po.id = purchase_order_items.purchase_order_id
                WHERE si.id = purchase_order_items.supplier_item_id 
                AND si.supplier_id != po.supplier_id
            )');

        if ($purchaseOrderId) {
            $query->where('purchase_order_id', $purchaseOrderId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Display summary of mismatched items
     */
    private function displayMismatchSummary($mismatchedItems)
    {
        $this->table(
            ['PO ID', 'PO Number', 'Item ID', 'Item Name', 'Current Supplier Item ID', 'Current SI Supplier', 'Expected Supplier'],
            $mismatchedItems->map(function ($item) {
                return [
                    $item->purchase_order_id,
                    $item->purchaseOrder->purchase_order_no ?? 'N/A',
                    $item->item_id,
                    $item->item->name ?? 'N/A',
                    $item->supplier_item_id,
                    $item->supplierItem->supplier_id ?? 'N/A',
                    $item->purchaseOrder->supplier_id ?? 'N/A',
                ];
            })->toArray()
        );
    }

    /**
     * Correct supplier item assignments
     */
    private function correctSupplierItemAssignments($mismatchedItems, $dryRun = false)
    {
        $results = [
            'total_processed' => 0,
            'successful_corrections' => 0,
            'failed_corrections' => 0,
            'no_matching_supplier_item' => 0,
            'corrections' => [],
            'failures' => [],
            'warnings' => []
        ];

        foreach ($mismatchedItems as $purchaseOrderItem) {
            $results['total_processed']++;

            try {
                // Find the correct supplier item for this purchase order's supplier and item
                $correctSupplierItem = SupplierItem::where('supplier_id', $purchaseOrderItem->purchaseOrder->supplier_id)
                    ->where('item_id', $purchaseOrderItem->item_id)
                    ->first();

                if (!$correctSupplierItem) {
                    $results['no_matching_supplier_item']++;
                    $results['warnings'][] = [
                        'purchase_order_item_id' => $purchaseOrderItem->id,
                        'purchase_order_id' => $purchaseOrderItem->purchase_order_id,
                        'item_id' => $purchaseOrderItem->item_id,
                        'message' => 'No matching supplier item found for the correct supplier'
                    ];
                    
                    $this->warn("PO Item {$purchaseOrderItem->id}: No matching supplier item found for supplier {$purchaseOrderItem->purchaseOrder->supplier_id} and item {$purchaseOrderItem->item_id}");
                    continue;
                }

                if (!$dryRun) {
                    DB::beginTransaction();
                    
                    $oldSupplierItemId = $purchaseOrderItem->supplier_item_id;
                    $purchaseOrderItem->supplier_item_id = $correctSupplierItem->id;
                    $purchaseOrderItem->save();
                    
                    DB::commit();

                    // Log the change
                    Log::info('Purchase order item supplier item corrected', [
                        'purchase_order_item_id' => $purchaseOrderItem->id,
                        'purchase_order_id' => $purchaseOrderItem->purchase_order_id,
                        'old_supplier_item_id' => $oldSupplierItemId,
                        'new_supplier_item_id' => $correctSupplierItem->id,
                        'item_id' => $purchaseOrderItem->item_id
                    ]);

                    $results['corrections'][] = [
                        'purchase_order_item_id' => $purchaseOrderItem->id,
                        'purchase_order_id' => $purchaseOrderItem->purchase_order_id,
                        'old_supplier_item_id' => $oldSupplierItemId,
                        'new_supplier_item_id' => $correctSupplierItem->id
                    ];
                }

                $results['successful_corrections']++;
                $this->info("✓ PO Item {$purchaseOrderItem->id}: Updated supplier item from {$purchaseOrderItem->supplier_item_id} to {$correctSupplierItem->id}");

            } catch (\Exception $e) {
                if (!$dryRun) {
                    DB::rollBack();
                }

                $results['failed_corrections']++;
                $results['failures'][] = [
                    'purchase_order_item_id' => $purchaseOrderItem->id,
                    'purchase_order_id' => $purchaseOrderItem->purchase_order_id,
                    'error' => $e->getMessage()
                ];

                $this->error("✗ PO Item {$purchaseOrderItem->id}: Failed to update - {$e->getMessage()}");
                
                Log::error('Failed to correct purchase order item supplier item', [
                    'purchase_order_item_id' => $purchaseOrderItem->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $results;
    }

    /**
     * Display correction results
     */
    private function displayResults($results, $dryRun = false)
    {
        $this->newLine();
        $this->info('=== CORRECTION RESULTS ===');
        
        if ($dryRun) {
            $this->info('DRY RUN - No actual changes were made');
        }

        $this->info("Total items processed: {$results['total_processed']}");
        $this->info("Successful corrections: {$results['successful_corrections']}");
        $this->info("Failed corrections: {$results['failed_corrections']}");
        $this->info("Items without matching supplier item: {$results['no_matching_supplier_item']}");

        if (!empty($results['failures'])) {
            $this->newLine();
            $this->error('Failed corrections:');
            foreach ($results['failures'] as $failure) {
                $this->error("- PO Item {$failure['purchase_order_item_id']}: {$failure['error']}");
            }
        }

        if (!empty($results['warnings'])) {
            $this->newLine();
            $this->warn('Items that need manual attention:');
            foreach ($results['warnings'] as $warning) {
                $this->warn("- PO Item {$warning['purchase_order_item_id']}: {$warning['message']}");
            }
        }

        // Summary table
        if (!$dryRun && $results['successful_corrections'] > 0) {
            $this->newLine();
            $this->info('Summary of corrections made:');
            $this->table(
                ['PO Item ID', 'PO ID', 'Old Supplier Item', 'New Supplier Item'],
                collect($results['corrections'])->map(function ($correction) {
                    return [
                        $correction['purchase_order_item_id'],
                        $correction['purchase_order_id'],
                        $correction['old_supplier_item_id'],
                        $correction['new_supplier_item_id']
                    ];
                })->toArray()
            );
        }
    }
}