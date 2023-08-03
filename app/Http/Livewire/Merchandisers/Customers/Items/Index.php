<?php

namespace App\Http\Livewire\Merchandisers\Customers\Items;

use App\Enums\ItemType;
use App\Models\Item;
use App\Models\MerchandiserCustomer;
use App\Models\MerchandiserCustomerItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'default'],
        'selectBelowInventoryLevel' => ['except' => 'All'],
    ];

    public $search;
    public $merchandiserCustomer;
    public $sortBy = 'default';
    public $selectBelowInventoryLevel = 'All';

    public function mount($merchandiserCustomerId)
    {
        $this->merchandiserCustomer = MerchandiserCustomer::find($merchandiserCustomerId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMerchandiserCustomerItem',
            'syncItems'
        ];
    }

    public function delete(MerchandiserCustomerItem $merchandiserCustomerItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiserCustomerItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiserCustomerItem' => $merchandiserCustomerItem->id]
        ]);
    }

    public function deleteMerchandiserCustomerItem($data)
    {
        if ($merchandiserCustomerItem = MerchandiserCustomerItem::find(Arr::get($data, 'data.merchandiserCustomerItem'))) {
            $merchandiserCustomerItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser customer item has been deleted.',
            ]);
        }
    }

    public function sync()
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Sync Items',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'syncItems',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Sync',
            'reverseButtons' => true
        ]);
    }

    public function syncItems()
    {
        $items = Item::where('item_type', ItemType::GOODS)->get();
        $isNewItemCreated = false;
        $itemCount = 0;
        
        foreach ($items as $item) {
            $existingItem = MerchandiserCustomerItem::where('item_id', $item->id)
                ->where('merchandiser_customer_id', $this->merchandiserCustomer->id)->first();
            
            if (!$existingItem) {
                $merchandiserCustomerItem = new MerchandiserCustomerItem();
                $merchandiserCustomerItem->merchandiser_customer_id = $this->merchandiserCustomer->id;
                $merchandiserCustomerItem->item_id = $item->id;
                $merchandiserCustomerItem->save();
                $isNewItemCreated = true;
                $itemCount++;
            }
        }

        if ($isNewItemCreated) {
            $message = 'Successfully synchronized'. ' ' . number_format($itemCount) . ' ' . 'item(s).';
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $message,
            ]);
        } else {
            $this->alert('info', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => 'No new items were synchronized.',
                'showConfirmButton' => true,
                'confirmButtonText' => 'Ok'
            ]);
        }
    }

    public function fetchData()
    {
        $results = $this->merchandiserCustomer->merchandiserCustomerItems()
            ->searchMerchandiserItems($this->search);

        if ($this->selectBelowInventoryLevel != 'All') {
            $results->whereColumn('stocks', '<', 'inventory_level');
        }
            
        switch ($this->sortBy) {
            case 'stocks-asc':
                $results->orderBy('stocks');
                break;
            case 'stocks-desc':
                $results->orderByDesc('stocks');
                break;
            case 'received-date-asc':
                $results->orderBy('received_stocks_at');
                break;
            case 'received-date-desc':
                $results->orderByDesc('received_stocks_at');
                break;
            default:
                $results->orderByDesc('id');
                break;
        }

        return $results->paginate();
    }

    public function render()
    {
        $merchandiserCustomerItems = $this->fetchData();
        $totalItems = $this->merchandiserCustomer->merchandiserCustomerItems()->count();
        $totalItemsWith0Stocks = $this->merchandiserCustomer->merchandiserCustomerItems()
            ->where('stocks', 0)->count();
        $totalItemsBelowInventoryLevel = $this->merchandiserCustomer->merchandiserCustomerItems()
            ->whereColumn('stocks', '<', 'inventory_level')->count();

        return view('livewire.merchandisers.customers.items.index', 
            compact(
                'merchandiserCustomerItems', 
                'totalItems',
                'totalItemsWith0Stocks',
                'totalItemsBelowInventoryLevel'
            ));
    }
}
