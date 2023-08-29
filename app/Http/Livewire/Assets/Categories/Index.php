<?php

namespace App\Http\Livewire\Assets\Categories;

use App\Models\AssetCategory;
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
            'deleteAssetCategory'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(AssetCategory $assetCategory)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Asset Category',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAssetCategory',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['assetCategory' => $assetCategory->id]
        ]);
    }

    public function deleteAssetCategory($data)
    {
        if ($assetCategory = AssetCategory::find(Arr::get($data, 'data.assetCategory'))) {
            $assetCategory->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The asset category has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $assetCategories = AssetCategory::searchAssetCategories($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.assets.categories.index', 
            compact('assetCategories'));
    }
}
