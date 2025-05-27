<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateYesterdayPopularItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'popular-items:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $newItems = DB::table('items')
            ->whereNull('deleted_at') // ignore soft-deleted
            ->whereNotIn('id', function ($query) {
                $query->select('item_id')->from('popular_items');
            })
            ->get();

        foreach ($newItems as $item) {
            DB::table('popular_items')->insert([
                'item_id' => $item->id,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at
            ]);
        }
        
        if ($newItems->count()) {
            $this->info("Added {$newItems->count()} new items to popular items.");
        }

        // STEP 2: Find the most recent date with cart items
        $latestDate = DB::table('cart_items')
            ->selectRaw('DATE(receipt_date) as date')
            ->orderByDesc('date')
            ->limit(1)
            ->value('date');

        if (!$latestDate) {
            $this->info('No cart_items found. Skipping update.');
            return;
        }

        $this->info("Updating sales from latest date: $latestDate");

        // STEP 3: Fetch item sale quantities for that date
        $soldItems = DB::table('cart_items')
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereDate('created_at', $latestDate)
            ->groupBy('item_id')
            ->get();

        // STEP 4: Reset last_day_sold_quantity to 0 before update
        DB::table('popular_items')->update(['last_day_sold_quantity' => 0]);

        // STEP 5: Apply the sales quantities
        foreach ($soldItems as $sold) {
            DB::table('popular_items')
                ->where('item_id', $sold->item_id)
                ->update(['last_day_sold_quantity' => $sold->total_quantity]);
        }

        $this->info('Popular items updated successfully.');
    }
}
