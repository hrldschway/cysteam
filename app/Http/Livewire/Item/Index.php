<?php

namespace App\Http\Livewire\Item;

use App\Enums\ItemType;
use App\Enums\ManagerCodeUsageType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\ManagerCode;
use App\Models\Section;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert, GenerateManagerCodeUsageTrait;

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

    public function confirmDeleteItem(int $itemId)
    {
        $item = Item::find($itemId);
        $this->dispatchBrowserEvent('delete-item-password-input', compact('item'));
    }

    public function deleteItem(Item $item)
    {
        $item->deleted_by = auth()->user()->id;
        $item->save();
        $item->delete();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The item was successfully deleted.',
        ]);
    }

    public function validateUserPassword(int $itemId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($itemId, $data)
    {
        $item = Item::find($itemId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($item, $managerCode, ManagerCodeUsageType::DELETE);

        return null; // Validation passed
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
