<?php

namespace App\Http\Livewire\Histories;

use App\Enums\ItemHistoryType;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class ItemHistoryTabs extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;
    public $activeTab = 'price'; // Default to price tab

    protected $queryString = [
        'activeTab' => ['except' => 'price']
    ];

    protected $listeners = ['setActiveTab', 'refresh' => '$refresh'];

    protected function getItem()
    {
        return Item::find($this->itemId);
    }

    protected function getHistoriesByType($type)
    {
        $item = $this->getItem();
        return $item->itemHistories()
            ->where('type', $type)
            ->orderByDesc('created_at')
            ->paginate(5, ['*'], $type . 'Page');
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = $this->getItem();
        
        // Get histories based on active tab
        $histories = null;
        switch ($this->activeTab) {
            case 'price':
                $histories = $this->getHistoriesByType(ItemHistoryType::PRICE);
                break;
            case 'cost':
                $histories = $this->getHistoriesByType(ItemHistoryType::COST);
                break;
            case 'supplier':
                $histories = $this->getHistoriesByType(ItemHistoryType::SUPPLIER);
                break;
            case 'name':
                $histories = $this->getHistoriesByType(ItemHistoryType::NAME);
                break;
        }

        return view('livewire.histories.item-history-tabs', compact('item', 'histories'));
    }
}
