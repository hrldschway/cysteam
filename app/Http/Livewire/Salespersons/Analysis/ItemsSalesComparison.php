<?php

namespace App\Http\Livewire\Salespersons\Analysis;

use App\Models\Item;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class ItemsSalesComparison extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $salesperson;
    public $currentYear, $currentMonth, $pastMonth1, $pastMonth2;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);

        $this->currentYear = date('Y');
        $this->currentMonth = date('Y-m');
        $this->pastMonth1 = date('Y-m', strtotime('-1 month'));
        $this->pastMonth2 = date('Y-m', strtotime('-2 months'));
    }

    public function render()
    {
        $items = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->currentMonth))), $this->salesperson->id])
            ->get();

        $pastMonth1Sales = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth1))), $this->salesperson->id])
            ->get();

        $pastMonth2Sales = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth2))), $this->salesperson->id])
            ->get();

        $consolidatedItems = [];

        foreach ($items as $item) {
            $consolidatedItems[$item->id]['id'] = $item->id;
            $consolidatedItems[$item->id]['name'] = $item->name;
            $consolidatedItems[$item->id]['currentMonth'] = $item->quantity_sold;
        }

        foreach ($pastMonth1Sales as $item) {
            $consolidatedItems[$item->id]['pastMonth'] = $item->quantity_sold;
        }

        foreach ($pastMonth2Sales as $item) {
            $consolidatedItems[$item->id]['past2Month'] = $item->quantity_sold;
        }

        return view(
            'livewire.salespersons.analysis.items-sales-comparison',
            compact('consolidatedItems')
        );
    }
}
