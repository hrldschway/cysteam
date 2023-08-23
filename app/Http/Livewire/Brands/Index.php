<?php

namespace App\Http\Livewire\Brands;

use App\Models\Brand;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteBrand'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Brand $brand)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Brand',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBrand',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['brand' => $brand->id]
        ]);
    }

    public function deleteBrand($data)
    {
        if ($brand = Brand::find(Arr::get($data, 'data.brand'))) {
            $brand->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The brand has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $brands = Brand::searchBrands($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.brands.index', compact('brands'));
    }
}
