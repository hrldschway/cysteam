<?php

namespace App\Http\Livewire\Assets;

use App\Models\Asset;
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
            'deleteAsset'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Asset $asset)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Asset',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAsset',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['asset' => $asset->id]
        ]);
    }

    public function deleteAsset($data)
    {
        if ($asset = Asset::find(Arr::get($data, 'data.asset'))) {
            $asset->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The asset has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $assets = Asset::searchAssets($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.assets.index', compact('assets'));
    }
}
