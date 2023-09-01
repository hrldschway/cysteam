<?php

namespace App\Http\Livewire\Assets\Maintenances;

use App\Models\AssetMaintenance;
use App\Traits\CustomWithPagination;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination, PayableTransactionTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $assetId;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteAssetMaintenance',
            'submitAssetMaintenance'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($assetId)
    {
        $this->assetId = $assetId;
    }

    public function delete(AssetMaintenance $assetMaintenance)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Asset Maintenance',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAssetMaintenance',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['assetMaintenance' => $assetMaintenance->id]
        ]);
    }

    public function deleteAssetMaintenance($data)
    {
        if ($assetMaintenance = AssetMaintenance::find(Arr::get($data, 'data.assetMaintenance'))) {
            $assetMaintenance->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The asset maintenance has been deleted.',
            ]);
        }
    }

    public function submit(AssetMaintenance $assetMaintenance)
    {
        $this->alert('warning', 'Submit Asset Maintenance', [
            'text' => 'Once you submit, you won\'t be able to revert this!',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'submitAssetMaintenance',
            'reverseButtons' => true,
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['assetMaintenance' => $assetMaintenance->id]
        ]);
    }

    public function submitAssetMaintenance($data)
    {
        $assetMaintenance = AssetMaintenance::find(Arr::get($data, 'data.assetMaintenance'));
        $assetMaintenance->is_submitted = 1;
        $assetMaintenance->save();
		
        $this->createPayableTransaction($assetMaintenance, $assetMaintenance->asset->payable->id, $assetMaintenance->cost, 'add');

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 4000,
            'toast' => false,
            'text' => 'The asset maintenance was submitted successfully to payables.',
        ]);
    }

    public function render()
    {
        $assetMaintenances = AssetMaintenance::searchAssetMaintenances($this->search)
            ->where('asset_id', $this->assetId)->orderByDesc('id')->paginate(10);

        return view('livewire.assets.maintenances.index', 
            compact('assetMaintenances'));
    }
}
