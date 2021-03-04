<?php

namespace App\Http\Livewire\GeneralInventories;

use App\Models\User;
use App\Models\GeneralInventory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $source = 'All';

    public $user = 'All';

    public $startDateRange;

    public $endDateRange;

    public function mount()
    {
        $this->startDateRange = date('Y-m-d');
        $this->endDateRange = date('Y-m-d');
    }
    
    public function render()
    {
        // dump($this->startDateRange);
        // dump($this->endDateRange);
        $users = User::whereHas('generalInventories')->get();

        $generalInventorySources = GeneralInventory::select('source_type')->distinct()->get();

        $generalInventories = GeneralInventory::whereDate('created_at', '>=' , $this->startDateRange)
            ->whereDate('created_at', '<=' , $this->endDateRange)
            ->when($this->user != 'All', function($query) {
                $query->where('user_id', $this->user);
            })->when($this->source != 'All', function($query) {
                $query->where('source_type', $this->source);
            })->latest()->paginate();

        return view('livewire.general-inventories.index', compact('users', 'generalInventorySources', 'generalInventories'));
    }
}
