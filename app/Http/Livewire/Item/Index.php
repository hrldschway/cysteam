<?php

namespace App\Http\Livewire\Item;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';

    public $search;
    public $category = 'All';
    public $section = 'All';
    public $brand = 'All';
    public $selectedType = 'All';
    public $selectedItemStatus = 'active';
    public $itemTypes;

    protected function queryString()
    {
        return [
            'search' => ['except' => ''],
            'category' => ['except' => 'All'],
            'section' => ['except' => 'All'],
            'brand' => ['except' => 'All'],
            'selectedType' => ['except' => 'All', 'as' => 'type'],
            'selectedItemStatus' => ['except' => '', 'as' => 'item_status']
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteItem'
        ];
    }

    protected function rules()
    {
        return [
            'name' => ['required'],
        ];
    }

    protected function getItemStatuses()
    {
        return [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'all' => 'All Items'
        ];
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, [
            'search',
            'category',
            'section',
            'brand',
            'selectedType'
        ])) {
            $this->resetPage();
        }
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Item $item)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['item' => $item->id]
        ]);
    }

    public function deleteItem($data)
    {
        if ($item = Item::find(Arr::get($data, 'data.item'))) {
            $item->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item has been deleted.',
            ]);
        }
    }

    public function mount()
    {
        $this->itemTypes = ItemType::getValues();
    }

    public function render()
    {
        $itemsStats = Item::all();
        $itemGoods = $itemsStats->where('item_type', ItemType::GOODS)->count();
        $itemServices = $itemsStats->where('item_type', ItemType::SERVICES)->count();
        $itemRentals = $itemsStats->where('item_type', ItemType::RENTAL)->count();
        $categories = Category::whereHas('items')->get();
        $brands = Brand::whereHas('items')->get();
        $sections = Section::whereHas('items')->get();
        $itemStatuses = $this->getItemStatuses();

        $items = Item::searchItems($this->search)
            ->when($this->category != 'All', function ($query) {
                $query->where('category_id', $this->category);
            })->when($this->brand != 'All', function ($query) {
                $query->where('brand_id', $this->brand);
            })->when($this->section != 'All', function ($query) {
                $query->where('section_id', $this->section);
            })->when($this->selectedType != 'All', function ($query) {
                $query->where('item_type', $this->selectedType);
            })->when(array_key_exists($this->selectedItemStatus, $itemStatuses), function ($query) {
                switch ($this->selectedItemStatus) {
                    case 'active':
                        $query->active();
                        break;
                    case 'inactive':
                        $query->active(false);
                        break;
                    default:
                        $query;
                        break;
                }
                return $query;
            })
            ->orderBy('name')->paginate();

        return view('livewire.item.index', compact(
            'itemStatuses',
            'items',
            'categories',
            'brands',
            'sections',
            'itemGoods',
            'itemServices',
            'itemRentals'
        ));
    }
}
