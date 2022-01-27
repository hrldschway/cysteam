<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\CartItem;
use App\Models\AdvanceItemInventoryMovement;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Enums\DateFilter;

class AdvanceItemInventoryMovementJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'advance:item-inventory-movement';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Everyday this command summary the movement of the items";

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
        AdvanceItemInventoryMovement::where('created_at', '>=', Carbon::today())->delete();
        
        $items = Item::all();
        foreach ($items as $item) {
            $dateFilters = DateFilter::asArray();
            $cartItem = false;
            foreach ($dateFilters as $dateFilter) {
                if ($cartItem) {
                    break;
                }

                switch ($dateFilter) {
                    case DateFilter::LAST_TWO_WEEKS:
                        $cartItem = CartItem::where('created_at', '>=', Carbon::today()->subDays(14))->where('item_id', $item->id)->first();
                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_TWO_WEEKS);
                        break;
                    case DateFilter::LAST_THREE_WEEKS:
                        $cartItem = CartItem::where('created_at', '>=', Carbon::today()->subDays(21))->where('item_id', $item->id)->first();

                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_THREE_WEEKS);
                        break;
                    case DateFilter::LAST_FOUR_WEEKS:
                        $cartItem = CartItem::where('created_at', '>=', Carbon::today()->subDays(28))->where('item_id', $item->id)->first();

                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_FOUR_WEEKS);
                        break;
                    case DateFilter::LAST_MONTH:
                        $cartItem = CartItem::whereMonth('created_at', Carbon::now()->subMonth()->month)->where('item_id', $item->id)->first();

                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_MONTH);
                        break;
                    case DateFilter::LAST_TWO_MONTHS:
                        $cartItem = CartItem::whereMonth('created_at', Carbon::now()->subMonth(2)->month)->where('item_id', $item->id)->first();

                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_TWO_MONTHS);
                        break;
                    case DateFilter::LAST_THREE_MONTHS:
                        $cartItem = CartItem::whereMonth('created_at', Carbon::now()->subMonth(3)->month)->where('item_id', $item->id)->first();

                        $this->saveAdvanceItemInventoryMovement($cartItem, DateFilter::LAST_THREE_MONTHS);
                        break;
                    default:
                        $this->saveAdvanceItemInventoryMovement($item, DateFilter::MORE_THAN_THREE_MONTHS);
                        $found = true;
                        break;
                }
            }
        }
    }

    private function saveAdvanceItemInventoryMovement($item, $dateFilter)
    {
        if ($item) {
            $data = [
                "item_id" => $item->item_id ?? $item->id,
                "date_filter" => $dateFilter,
                "cart_id" => $item->cart_id ?? null,
                "created_at" => now(),
                "updated_at" => now()
            ];
    
            $advanceItemInventoryMovement = new AdvanceItemInventoryMovement;
            $advanceItemInventoryMovement->insert($data);
        }
    }
}
