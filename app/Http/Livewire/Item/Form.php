<?php

namespace App\Http\Livewire\Item;

use App\Enums\CostingMethod;
use App\Enums\ItemHistoryType;
use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Category;
use App\Models\Item;
use App\Models\SupplierItem;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public Item $item;
    public $supplierIds = [];
    public $supplierInputs = [];
    public $supplierId, $supplierPrice, $supplierRemarks;

    protected function rules()
    {
        return [
            'item.name' => ['required', 'unique:items,name'],
            'item.item_code' => ['nullable', 'unique:items,item_code'],
            'item.box_code' => ['nullable', 'unique:items,box_code'],
            'item.package_code' => ['nullable', 'unique:items,package_code'],
            'item.price' => ['required', 'numeric', 'gt:0'],
            'item.item_type' => ['required', new EnumValue(ItemType::class)],
            'item.costing_method' => ['required', new EnumValue(CostingMethod::class)],
            'item.reorder_point' => ['nullable', 'numeric', 'min:0'],
            'item.unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)],
            'item.income_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.inventory_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.expense_coa_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'item.category_id' => ['nullable', 'exists:categories,id'],
            'item.section_id' => ['nullable', 'exists:sections,id'],
            'item.brand_id' => ['nullable', 'exists:brands,id'],
            'item.duration_before_expiration' => ['nullable', 'numeric', 'min:0'],
            'item.is_available' => ['required', 'boolean'],
        ];
    }

    public function resetSupplierInputs()
    {
        $this->reset(['supplierId', 'supplierPrice', 'supplierRemarks']);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedItemItemType()
    {
        if ($this->item->item_type == ItemType::GOODS) {
            $this->dispatchBrowserEvent('render-suppliers-inputs');
        } else {
            $this->resetSupplierInputs();
            $this->reset('supplierInputs', 'supplierIds');
            $this->dispatchBrowserEvent('hide-suppliers-select');
        }
    }

    public function attachSupplier()
    {
        $validatedSupplier = $this->validate([
            'supplierId' => 'required|exists:suppliers,id',
            'supplierPrice' => 'required|numeric|gt:0',
            'supplierRemarks' => 'nullable',
        ], [], [
            'supplierId' => 'supplier'
        ]);

        $attachedSupplierData = [
            'supplierId' => $validatedSupplier['supplierId'],
            'supplierPrice' => $validatedSupplier['supplierPrice'],
            'supplierRemarks' => $validatedSupplier['supplierRemarks']
        ];

        array_push($this->supplierInputs, $attachedSupplierData);

        $this->supplierIds[] = $validatedSupplier['supplierId'];

        $this->resetSupplierInputs();

        $this->dispatchBrowserEvent('reset-supplier-select');
    }

    public function detachSupplier($key)
    {
        unset($this->supplierInputs[$key]);
        unset($this->supplierIds[$key]);
    }

    public function mount()
    {
        $this->item = new Item();
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function save()
    {
        $validatedData = $this->validate();

        try {
            DB::beginTransaction();
            $item = new Item();
            $item->name                       = $validatedData['item']['name'];
            $item->item_code                  = $validatedData['item']['item_code'] ?? null;
            $item->box_code                   = $validatedData['item']['box_code'] ?? null;
            $item->package_code               = $validatedData['item']['package_code'] ?? null;
            $item->price                      = $validatedData['item']['price'];
            $item->item_type                  = $validatedData['item']['item_type'];
            $item->costing_method             = $validatedData['item']['costing_method'];
            $item->reorder_point              = $validatedData['item']['reorder_point'] ?? 0;
            $item->unit_of_measurement        = $validatedData['item']['unit_of_measurement'] ?? null;
            $item->income_coa_id              = $validatedData['item']['income_coa_id'] ?? null;

            if ($item->item_type == ItemType::GOODS) {
                $item->inventory_coa_id       = $validatedData['item']['inventory_coa_id'] ?? null;
            }

            $item->expense_coa_id             = $validatedData['item']['expense_coa_id'] ?? null;
            $item->category_id                = $validatedData['item']['category_id'] ?? null;
            $item->section_id                 = $validatedData['item']['section_id'] ?? null;
            $item->brand_id                   = $validatedData['item']['brand_id'] ?? null;
            $item->duration_before_expiration = $validatedData['item']['duration_before_expiration'] ?? null;
            $item->is_available               = $validatedData['item']['is_available'];
            $item->save();

            event(new ItemHistoryWasGenerated(ItemHistoryType::PRICE(), $item->id, 0, $item->price_with_tax, auth()->user()->id));

            if ($this->supplierInputs) {
                foreach ($this->supplierInputs as $key => $supplierInput) {
                    $supplierItem = new SupplierItem();
                    $supplierItem->supplier_id = $supplierInput['supplierId'];
                    $supplierItem->item_id     = $item->id;
                    $supplierItem->price       = $supplierInput['supplierPrice'];
                    $supplierItem->discount    = 0;
                    $supplierItem->remarks     = $supplierInput['supplierRemarks'] ?? null;
                    $supplierItem->save();
                }
            }
            DB::commit();

            $this->closeModal();
            $this->emitTo('item.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item was successfully created.',
            ]);

        } catch (\Throwable $th) {
            DB::rollback();
            
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null, 
                'confirmButtonText' => 'Okay',
                'showConfirmButton' => true,
                'toast' => false,
                'text' => 'Something went wrong when creating the item.',
            ]);
        }
    }

    public function render()
    {
        $itemTypes = ItemType::getValues();
        $costingMethods = CostingMethod::getValues();
        $unitOfMeasurements = UnitOfMeasurement::getValues();
        $categories = Category::select('id', 'name')->get();

        return view('livewire.item.form', 
            compact(
                'itemTypes',
                'costingMethods',
                'unitOfMeasurements',
                'categories'
            )
        );
    }
}
