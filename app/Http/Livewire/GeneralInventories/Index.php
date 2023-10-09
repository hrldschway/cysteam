<?php

namespace App\Http\Livewire\GeneralInventories;

use App\Models\Brand;
use App\Models\User;
use App\Models\Item;
use App\Models\GeneralInventory;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
 
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'source' => ['except' => 'All'],
        'user' => ['except' => 'All'],
        'item' => ['except' => 'All'],
        'selectedBrand' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];
    
    public $source = 'All';
    public $user = 'All';
    public $item = 'All';
    public $brands;
    public $selectedBrand = 'All';
    public $startDateRange;
    public $endDateRange;
    
    public function updated($propertyName)
    {
        if (in_array($propertyName, [
            'source',
            'user',
            'item',
            'selectedBrand',
            'startDateRange',
            'endDateRange'
        ])) {
            $this->resetPage();
        }
    }

    public function mount()
    {
        $this->startDateRange = Carbon::parse($this->startDateRange)->startOfMonth()->format('Y-m-d') ?? Carbon::parse(now()->startOfMonth())->format('Y-m-d');
        $this->endDateRange = Carbon::parse($this->endDateRange)->endOfMonth()->format('Y-m-d') ?? Carbon::parse(now()->endOfMonth())->format('Y-m-d');

        $this->brands = Brand::whereHas('items')->get();
    }
    
    public function render()
    {
        $selectedBrand = $this->selectedBrand;
        $users = User::whereHas('generalInventories')->get();
        $items = Item::whereHas('generalInventories')->get();
        $generalInventorySources = GeneralInventory::select('source_type')->distinct()->get();

        $generalInventories = GeneralInventory::whereDate('created_at', '>=' , $this->startDateRange)
            ->whereDate('created_at', '<=' , $this->endDateRange)
            ->when($this->user != 'All', function($query) {
                $query->where('user_id', $this->user);
            })->when($this->source != 'All', function($query) {
                $query->where('source_type', $this->source);
            })->when($this->item != 'All', function($query) {
                $query->where('item_id', $this->item);
            })->when($this->selectedBrand != 'All', function($query) use($selectedBrand) {
                $query->whereHas('item', function($query) use($selectedBrand) {
                    $query->whereHas('brand', function($query) use($selectedBrand) {
                            $query->whereId($selectedBrand);
                    });
                });
            })->orderByDesc('id')->paginate();

        return view('livewire.general-inventories.index', 
            compact(
                'users', 
                'items', 
                'generalInventorySources', 
                'generalInventories'
            )
        );
    }
}
