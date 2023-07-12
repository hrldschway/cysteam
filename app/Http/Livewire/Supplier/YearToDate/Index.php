<?php

namespace App\Http\Livewire\Supplier\YearToDate;

use App\Traits\SupplierReportTrait;
use Livewire\Component;

class Index extends Component
{
    use SupplierReportTrait;

    public $supplierId;

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    public function render()
    {
        $currentYearMonths = $this->getMonthlySalesByCurrentYear($this->supplierId);
        $previousYearMonths = $this->getMonthlySalesByPreviousYear($this->supplierId);

        return view('livewire.supplier.year-to-date.index', 
            compact('currentYearMonths', 'previousYearMonths'));
    }
}
