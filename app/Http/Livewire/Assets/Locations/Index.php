<?php

namespace App\Http\Livewire\Assets\Locations;

use App\Models\AssetLocation;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteAssetLocation'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(AssetLocation $assetLocation)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Asset Location',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAssetLocation',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['assetLocation' => $assetLocation->id]
        ]);
    }

    public function deleteAssetLocation($data)
    {
        if ($assetLocation = AssetLocation::find(Arr::get($data, 'data.assetLocation'))) {
            $assetLocation->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The asset location has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $assetLocations = AssetLocation::searchAssetLocations($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.assets.locations.index', 
            compact('assetLocations'));
    }
}
