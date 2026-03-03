<?php

namespace App\Http\Livewire\Item\Forms;

use App\Enums\CostingMethod;
use App\Enums\ItemHistoryType;
use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Category;
use App\Models\ChartOfAccount;
use App\Models\Item;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Update extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $categoryName;
    public $sectionName;
    public $brandName;
    public $incomeCOAName;
    public $inventoryCOAName;
    public $expenseCOAName;
    public $previousPrice;
    public $previousName;

    protected function rules()
    {
        return [
            'item.name' => ['required', Rule::unique('items', 'name')->ignore($this->item->id)],
            'item.item_code' => ['nullable', Rule::unique('items', 'item_code')->ignore($this->item->id)],
            'item.box_code' => ['nullable', Rule::unique('items', 'box_code')->ignore($this->item->id)],
            'item.package_code' => ['nullable', Rule::unique('items', 'package_code')->ignore($this->item->id)],
            'item.price' => ['required', 'numeric', 'gt:0'],
            'item.item_type' => ['required', new EnumValue(ItemType::class)],
            'item.costing_method' => ['required', new EnumValue(CostingMethod::class)],
            'item.reorder_point' => ['nullable', 'numeric', 'min:0'],
            'item.unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)],
            'item.uom_quantity' => ['nullable', 'numeric'],
            'item.width' => ['nullable', 'numeric'],
            'item.height' => ['nullable', 'numeric'],
            'item.length' => ['nullable', 'numeric'], 
            'item.weight' => ['nullable', 'numeric'],
            'item.income_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.inventory_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.expense_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.category_id' => ['nullable', 'exists:categories,id'],
            'item.section_id' => ['nullable', 'exists:sections,id'],
            'item.brand_id' => ['nullable', 'exists:brands,id'],
            'item.duration_before_expiration' => ['nullable', 'numeric', 'min:0'],
            'item.reward_points' => ['nullable', 'numeric', 'gte:0'],
            'item.is_rewardable' => ['required', 'boolean'],
            'item.is_available' => ['required', 'boolean'],
            'item.is_active' => ['required', 'boolean'],
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
        $item = Item::find($itemId);
        $this->previousPrice = $item->price_with_tax;
        $this->previousName = $item->name;

        if ($this->item->category) {
            $this->categoryName = $this->item->category->name;
        }

        if ($this->item->section) {
            $this->sectionName = $this->item->section->name;
        }

        if ($this->item->brand) {
            $this->brandName = $this->item->brand->name;
        }
        
        if ($this->item->income_coa_id) {
            $incomeCOA = ChartOfAccount::find($this->item->income_coa_id);
            $this->incomeCOAName = $incomeCOA->code . ' ' . $incomeCOA->name;
        }
        
        if ($this->item->inventory_coa_id) {
            $inventoryCOA = ChartOfAccount::find($this->item->inventory_coa_id);
            $this->inventoryCOAName = $inventoryCOA->code . ' ' . $inventoryCOA->name;
        }
        
        if ($this->item->expense_coa_id) {
            $expenseCOA = ChartOfAccount::find($this->item->expense_coa_id);
            $this->expenseCOAName = $expenseCOA->code . ' ' . $expenseCOA->name;
        }
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function update()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $item = $this->item;
            $item->save();

            event(new ItemHistoryWasGenerated(ItemHistoryType::PRICE(), $item->id, $this->previousPrice, $item->price_with_tax, auth()->user()->id));
            event(new ItemHistoryWasGenerated(ItemHistoryType::NAME(), $item->id, $this->previousName, $item->name, auth()->user()->id));
            DB::commit();

            $this->closeModal();
            $this->emitTo('item.item-details', 'refresh');
            $this->emitTo('histories.item-history-tabs', 'refresh');
            $this->emitTo('item.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item was successfully updated.',
            ]);

        } catch (\Throwable $th) {
            DB::rollback();
            
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null, 
                'confirmButtonText' => 'Okay',
                'showConfirmButton' => true,
                'toast' => false,
                'text' => 'Something went wrong when updating the item.',
            ]);
        }
    }

    public function render()
    {
        $itemTypes = ItemType::getValues();
        $costingMethods = CostingMethod::getValues();
        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('livewire.item.forms.update', 
            compact(
                'itemTypes',
                'costingMethods',
                'unitOfMeasurements'
            )
        );
    }
}
