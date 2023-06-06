<?php

namespace App\Http\Livewire\Salespersons\Commissions;

use App\Models\EmployeeCommission;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    public $salespersonId;
    public $salesperson;

    public function mount($salespersonId)
    {
        $this->salespersonId = $salespersonId;
        $this->salesperson = Salesperson::find($salespersonId);
    }

    public function render()
    {
        $salespersonCommissions = EmployeeCommission::where('source_type', Salesperson::class)
            ->where('source_id', $this->salespersonId)->orderByDesc('id')->paginate();

        return view('livewire.salespersons.commissions.index', 
            compact('salespersonCommissions'));
    }
}
