<?php

namespace App\Http\Livewire\Assets;

use App\Enums\AssetStatus;
use App\Models\Asset;
use App\Models\Employee;
use App\Models\Payable;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $asset;
    public $categoryName;
    public $locationName;
    public $employeeName;

    protected function rules()
    {
        return [
            'asset.name' => ['bail', 'required'],
            'asset.description' => ['bail', 'nullable'],
            'asset.asset_category_id' => ['bail', 'nullable', 'exists:asset_categories,id'],
            'asset.asset_location_id' => ['bail', 'nullable', 'exists:asset_locations,id'],
            'asset.assign_to' => ['bail', 'nullable', 'exists:employees,id'],
            'asset.purchase_date' => ['bail', 'required', 'date'],
            'asset.purchase_price' => ['bail', 'required', 'numeric'],
            'asset.tag' => ['bail', 'nullable'],
            'asset.serial_number' => ['bail', 'nullable'],
            'asset.manufacturer' => ['bail', 'nullable'],
            'asset.model' => ['bail', 'nullable'],
            'asset.status' => ['bail', 'required'],
        ];
    }
    
    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function mount($assetId = null)
    {
        $this->asset = Asset::findOrNew($assetId);

        if ($this->asset->id) {
            $this->asset->purchase_date = 
                Carbon::parse($this->asset->purchase_date)->format('F j, Y');
        }

        if ($this->asset->id && $this->asset->assetCategory) {
            $this->categoryName = $this->asset->assetCategory->name;
        }

        if ($this->asset->id && $this->asset->assetLocation) {
            $this->locationName = $this->asset->assetLocation->name;
        }

        if ($this->asset->id && $this->asset->assign_to) {
            $employee = Employee::find($this->asset->assign_to);
            $this->employeeName = $employee->full_name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->asset->id ?
        'The asset was successfully updated.' :
        'The asset was successfully created.';

        $this->asset->purchase_date = Carbon::parse($this->asset->purchase_date)->format('Y-m-d');
        $this->asset->save();

        $assetAlreadyExists = Payable::where('partner_id', $this->asset->id)
            ->where('partner_type', Asset::class)->exists();

        if (!$assetAlreadyExists) {
            $payable = new Payable();
            $payable->partner_id = $this->asset->id;
            $payable->partner_type = Asset::class;
            $payable->balance = 0;
            $payable->last_payment = 0;
            $payable->save();
        }


        $this->closeModal();
        $this->emitTo('assets.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        $assetStatuses = AssetStatus::getValues();

        return view('livewire.assets.form', 
            compact('assetStatuses'));
    }
}
