<?php

namespace App\Http\Livewire\Assets\Maintenances;

use App\Models\AssetMaintenance;
use App\Models\Payable;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $assetId;
    public $assetMaintenance;

    protected function rules()
    {
        return [
            'assetMaintenance.description' => ['bail', 'required'],
            'assetMaintenance.start_date' => ['bail', 'required', 'date'],
            'assetMaintenance.end_date' => ['bail', 'required', 'date'],
            'assetMaintenance.cost' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function mount($assetId, $assetMaintenanceId = null)
    {
        $this->assetId = $assetId;
        $this->assetMaintenance = AssetMaintenance::findOrNew($assetMaintenanceId);

        if ($this->assetMaintenance->id) {
            $this->assetMaintenance->start_date = 
                Carbon::parse($this->assetMaintenance->start_date)->format('F j, Y');
        }

        if ($this->assetMaintenance->id) {
            $this->assetMaintenance->end_date = 
                Carbon::parse($this->assetMaintenance->end_date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->assetMaintenance->id ?
        'The asset maintenance was successfully updated.' :
        'The asset maintenance was successfully created.';

        $this->assetMaintenance->asset_id = $this->assetId;
        $this->assetMaintenance->start_date = Carbon::parse($this->assetMaintenance->start_date)->format('Y-m-d');
        $this->assetMaintenance->end_date = Carbon::parse($this->assetMaintenance->end_date)->format('Y-m-d');
        $this->assetMaintenance->save();

        $payable = new Payable();
        $payable->partner_id = $this->assetMaintenance->id;
        $payable->partner_type = AssetMaintenance::class;
        $payable->balance = 0;
        $payable->last_payment = 0;
        $payable->save();

        $this->closeModal();
        $this->emitTo('assets.maintenances.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.assets.maintenances.form');
    }
}
