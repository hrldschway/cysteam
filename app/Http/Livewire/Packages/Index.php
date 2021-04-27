<?php

namespace App\Http\Livewire\Packages;

use App\Models\Package;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function render()
    {        
        $packages = Package::searchPackages($this->searchQuery)->paginate();

        return view('livewire.packages.index', compact('packages'));
    }
}
