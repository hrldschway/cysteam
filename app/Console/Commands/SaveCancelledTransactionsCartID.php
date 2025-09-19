<?php

namespace App\Console\Commands;

use App\Models\CollectionTransaction;
use Illuminate\Console\Command;

class SaveCancelledTransactionsCartID extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cancelled-transactions-cart-id:save';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract and save cancelled cart IDs from collection transactions with CancelTransaction source type';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to process cancelled transactions cart IDs...');
        
        // Get collection transactions with CancelTransaction source type and remarks starting with 'Cart: '
        $collectionTransactions = CollectionTransaction::where('source_type', 'App\Models\CancelTransaction')
            ->where('remarks', 'LIKE', 'Cart: %')
            ->whereNull('cancelled_cart_id') // Only process records that don't have cart_id set yet
            ->get();
            
        $this->info("Found {$collectionTransactions->count()} transactions to process.");
        
        $processed = 0;
        $errors = 0;
        
        foreach ($collectionTransactions as $collectionTransaction) {
            try {
                // Extract cart ID from remarks using regex
                // Looking for the last group of numbers after a dash
                if (preg_match('/.*-(\d+)$/', $collectionTransaction->remarks, $matches)) {
                    $cartId = $matches[1];
                    
                    // Update the cancelled_cart_id
                    $collectionTransaction->cancelled_cart_id = $cartId;
                    $collectionTransaction->save();
                    
                    $processed++;
                    $this->line("Processed ID {$collectionTransaction->id}: Cart ID {$cartId} extracted from '{$collectionTransaction->remarks}'");
                } else {
                    $errors++;
                    $this->error("Could not extract cart ID from remarks: '{$collectionTransaction->remarks}' for transaction ID {$collectionTransaction->id}");
                }
            } catch (\Exception $e) {
                $errors++;
                $this->error("Error processing transaction ID {$collectionTransaction->id}: " . $e->getMessage());
            }
        }
        
        $this->info("\n=== Processing Complete ===");
        $this->info("Successfully processed: {$processed}");
        $this->error("Errors encountered: {$errors}");
        
        if ($processed > 0) {
            $this->info("Cart IDs have been successfully extracted and saved to cancelled_cart_id field.");
        }
        
        return 0;
    }
}
